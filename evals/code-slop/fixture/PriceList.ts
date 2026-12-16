import { type Price, parsePrice } from './price';

/** Prices arrive in cents; the ERP sends -1 for "on request". */
const ON_REQUEST = -1;

export function listPrices(rows: readonly unknown[]): Price[] {
  return rows.map(parsePrice).filter((price) => price.cents !== ON_REQUEST);
}

export function cheapest(prices: readonly Price[]): Price | undefined {
  return prices.reduce<Price | undefined>(
    (best, price) => (best === undefined || price.cents < best.cents ? price : best),
    undefined,
  );
}
