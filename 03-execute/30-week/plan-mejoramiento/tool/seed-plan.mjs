/** Split open demo lines into the three to keep and the lines to return. */
export function partitionRentalItems(rentals, keepOpenCount = 3) {
  const openItems = rentals.flatMap((rental) =>
    rental.items.map((item) => ({ rentalId: rental.id, item })),
  );

  return {
    keepOpen: openItems.slice(0, keepOpenCount),
    returnItems: openItems.slice(keepOpenCount),
  };
}
