/**
 * The price calculator: hours of a contingent on a tape measure, and what they cost. Amounts are calculated in cents,
 * so adding VAT never produces rounding crumbs. Rate, VAT and packages come from config/company.php.
 *
 * @param {{ rate: number, vat: number, hours: number, min: number, max: number, step: number,
 *           hoursPerMonth: number,
 *           packages: Array<{ name: string, hours: number, duration: string }> }} config
 */
export function priceCalculator(config) {
    const whole = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0, maximumFractionDigits: 0 });
    const exact = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 2, maximumFractionDigits: 2 });

    return {
        hours: config.hours,

        /** Takes any input and keeps it on a step of the scale, within the smallest package and the end of the tape. */
        set(value) {
            const hours = Math.round(Number(value) / config.step) * config.step;
            this.hours = Math.min(config.max, Math.max(config.min, hours || config.min));
        },

        /** Where the pointer stands on the tape, which starts at zero. */
        get position() {
            return `${(this.hours / config.max) * 100}%`;
        },

        // All three in cents.
        get net() {
            return Math.round(this.hours * config.rate * 100);
        },

        get tax() {
            return Math.round((this.net * config.vat) / 100);
        },

        get gross() {
            return this.net + this.tax;
        },

        /** The largest package that fits into the chosen hours, and the hours on top of it. */
        get fit() {
            const base = config.packages.filter((item) => item.hours <= this.hours).at(-1) ?? config.packages[0];

            return {
                name: base.name,
                duration: base.duration,
                extra: Math.max(0, this.hours - base.hours),
                months: Math.ceil(this.hours / config.hoursPerMonth),
            };
        },

        /** "5.000 €", or "1.187,50 €" when there are cents. */
        money(cents) {
            return (cents % 100 === 0 ? whole : exact).format(cents / 100);
        },
    };
}
