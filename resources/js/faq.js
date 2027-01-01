/**
 * FAQ page: category filter and free-text search. The answers are native <details> elements, so opening
 * and closing them needs no script.
 *
 * The entries are rendered server-side (so search engines see every answer); this component only
 * decides which ones are visible.
 *
 * @param {Array<{ category: string, text: string }>} entries question and answer text per entry
 */
export function faq(entries) {
    // The answers use non-breaking spaces (before "€"), which nobody types into a search field.
    const normalise = (text) => text.toLowerCase().replace(/\s+/g, ' ').trim();

    return {
        selectedCategory: 'all',
        searchQuery: '',

        matches(index) {
            const entry = entries[index];

            if (this.selectedCategory !== 'all' && entry.category !== this.selectedCategory) {
                return false;
            }

            const query = normalise(this.searchQuery);

            return query === '' || normalise(entry.text).includes(query);
        },

        get count() {
            return entries.filter((entry, index) => this.matches(index)).length;
        },

        get hasMatches() {
            return this.count > 0;
        },

        reset() {
            this.searchQuery = '';
            this.selectedCategory = 'all';
            this.$root.querySelectorAll('details[open]').forEach((details) => (details.open = false));
        },
    };
}
