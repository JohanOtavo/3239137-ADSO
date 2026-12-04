<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Adapters\Persistence\Database\DatabaseProducerRepository;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\QueryException;

/** NFR-2 - Concurrent rentals for one producer serialize their limit check. */
final class ProducerRentalLockTest extends IntegrationTestCase
{
    public function test_a_second_rental_waits_for_the_first_producers_limit_check(): void
    {
        $token = $this->signInAsAdmin();
        $created = $this->postJson('/api/v1/producers', [
            'full_name' => 'Productor bloqueado',
            'document_number' => '1098765432',
        ], $this->bearer($token))->assertStatus(201);
        $producerId = (string) $created->json('id');

        /** @var DatabaseManager $manager */
        $manager = $this->app->make('db');
        /** @var array<string, mixed> $settings */
        $settings = (array) config('database.connections.pgsql');
        $firstConnection = $manager->connectUsing('producer-limit-first', $settings, force: true);
        $secondConnection = $manager->connectUsing('producer-limit-second', $settings, force: true);

        $firstConnection->beginTransaction();

        try {
            $first = new DatabaseProducerRepository($firstConnection);
            self::assertNotNull($first->findForRental($producerId));

            // A real second PostgreSQL session must block on the producer row,
            // rather than reading the same open-equipment count concurrently.
            $secondConnection->statement("SET lock_timeout TO '250ms'");
            $second = new DatabaseProducerRepository($secondConnection);

            try {
                $second->findForRental($producerId);
                self::fail('The second rental should wait for the first transaction.');
            } catch (QueryException $failure) {
                self::assertStringContainsString('lock', strtolower($failure->getMessage()));
            }
        } finally {
            $firstConnection->rollBack();
            $manager->purge('producer-limit-first');
            $manager->purge('producer-limit-second');
        }
    }
}
