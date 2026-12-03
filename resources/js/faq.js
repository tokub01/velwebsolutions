/**
 * FAQ page: category filter, free-text search and a single open answer at a time.
 *
 * The entries are rendered server-side (so search engines see every answer); this component only
 * decides which ones are visible.
 *
 * @param {Array<{ category: string, text: string }>} entries question and answer text per entry
 */
export function faq(entries) {
    return {
        selectedCategory: 'all',
        searchQuery: '',
        openFaq: null,

        matches(index) {
            const entry = entries[index];

            if (this.selectedCategory !== 'all' && entry.category !== this.selectedCategory) {
                return false;
            }

            const query = this.searchQuery.trim().toLowerCase();

            return query === '' || entry.text.toLowerCase().includes(query);
        },

        get hasMatches() {
            return entries.some((entry, index) => this.matches(index));
        },

        toggle(index) {
            this.openFaq = this.openFaq === index ? null : index;
        },

        reset() {
            this.searchQuery = '';
            this.selectedCategory = 'all';
            this.openFaq = null;
        },
    };
}
