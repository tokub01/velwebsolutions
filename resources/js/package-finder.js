/**
 * The package finder: the number of pages on a tape measure, and the package with room for them. Amounts are calculated
 * in cents, so adding VAT never produces rounding crumbs. Prices, VAT, instalments and packages come from
 * config/company.php.
 *
 * @param {{ vat: number, pages: number, max: number, shares: number[],
 *           packages: Array<{ key: string, name: string, pages: number, price: number }> }} config
 */
export function packageFinder(config) {
    const whole = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 0, maximumFractionDigits: 0 });
    const exact = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: 2, maximumFractionDigits: 2 });

    return {
        pages: config.pages,
        care: false,

        /** Keeps any input on a whole page between one and the end of the tape. */
        set(value) {
            this.pages = Math.min(config.max, Math.max(1, Math.round(Number(value)) || 1));
        },

        /** Where the pointer stands on the tape, which starts at zero. */
        get position() {
            return `${(this.pages / config.max) * 100}%`;
        },

        /** The last notch of the tape stands for that many pages or more. */
        get pagesLabel() {
            if (this.pages === 1) {
                return '1 Seite';
            }

            return this.pages >= config.max ? `${config.max}+ Seiten` : `${this.pages} Seiten`;
        },

        /** The smallest package with room for the pages, or nothing beyond the largest one. */
        get fit() {
            return config.packages.find((item) => item.pages >= this.pages) ?? null;
        },

        // All amounts in cents.
        get net() {
            return (this.fit?.price ?? 0) * 100;
        },

        get tax() {
            return Math.round((this.net * config.vat) / 100);
        },

        get gross() {
            return this.net + this.tax;
        },

        /** The instalments of the net price; the last one takes what rounding leaves. */
        get parts() {
            const parts = config.shares.slice(0, -1).map((share) => Math.round((this.net * share) / 100));

            return [...parts, this.net - parts.reduce((sum, part) => sum + part, 0)];
        },

        get href() {
            return `/kontakt?paket=${this.fit?.key ?? 'individuell'}${this.care ? '&pflege=1' : ''}`;
        },

        get button() {
            return this.fit ? `${this.fit.name} anfragen` : 'Eigenes Angebot anfragen';
        },

        /** What a screen reader says for the position of the slider. */
        get spoken() {
            return this.fit ? `${this.pagesLabel}, Paket ${this.fit.name}, ${this.money(this.net)} netto` : `${this.pagesLabel}, eigenes Angebot`;
        },

        /** "3.000 €", or "507,60 €" when there are cents. */
        money(cents) {
            return (cents % 100 === 0 ? whole : exact).format(cents / 100);
        },
    };
}
