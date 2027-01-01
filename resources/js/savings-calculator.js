/**
 * What the work by hand costs per year, from the visitor's own numbers, and how many development hours that money
 * buys. Everything happens in the browser.
 *
 * @param {{ hours: number, cost: number, weeks: number, rate: number }} config
 */
export function savingsCalculator(config) {
    const euro = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0, maximumFractionDigits: 0 });

    return {
        hours: config.hours,
        cost: config.cost,

        get yearly() {
            return this.hours * this.cost * config.weeks;
        },

        get developmentHours() {
            return Math.round(this.yearly / config.rate);
        },

        money: (value) => euro.format(value),
    };
}
