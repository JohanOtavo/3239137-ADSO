import test from 'node:test';
import assert from 'node:assert/strict';

import { partitionRentalItems } from './seed-plan.mjs';

test('the demo keeps three lines open and returns the remaining seventeen', () => {
  const unreturnedRentals = Array.from({ length: 10 }, (_, rentalIndex) => ({
    id: `rental-${rentalIndex}`,
    items: Array.from({ length: 2 }, (_, itemIndex) => ({
      id: `item-${rentalIndex}-${itemIndex}`,
      returned_at: null,
    })),
  }));

  const { keepOpen, returnItems } = partitionRentalItems(unreturnedRentals);

  assert.equal(keepOpen.length, 3);
  assert.equal(returnItems.length, 17);
  assert.equal(new Set([...keepOpen, ...returnItems].map(({ item }) => item.id)).size, 20);
  assert.ok(keepOpen.every(({ item }) => item.returned_at === null));
});

test('zero overdue lines returns every unreturned line', () => {
  const rentals = [{ id: 'rental-1', items: [{ id: 'item-1', returned_at: null }] }];

  const { keepOpen, returnItems } = partitionRentalItems(rentals, 0);

  assert.deepEqual(keepOpen, []);
  assert.deepEqual(returnItems.map(({ item }) => item.id), ['item-1']);
});
