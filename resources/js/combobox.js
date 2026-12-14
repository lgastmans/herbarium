// Type-ahead filter on the Explore page. A list filter holds all its options and
// matches them locally; a remote one (species) asks the Livewire component.
const SHOWN = 100;
const SUGGEST_DELAY = 200;

document.addEventListener('alpine:init', () => {
    window.Alpine.data('combobox', function ({ model, options, selected }) {
        const remote = options === null;

        return {
            id: this.$wire.entangle(model).live,
            // Name of the chosen suggestion; list filters look theirs up in the options.
            chosen: selected,
            text: selected,
            suggestions: [],
            open: false,
            active: 0,
            timer: null,

            // Name of the chosen option.
            label() {
                return remote ? this.chosen : options.find((option) => option.id === String(this.id))?.name ?? '';
            },

            get matches() {
                if (remote) return this.suggestions;
                const needle = this.text.trim().toLowerCase();
                const all = needle === '' || this.text === this.label();
                return (all ? options : options.filter((option) => option.name.toLowerCase().includes(needle))).slice(0, SHOWN);
            },

            get expanded() {
                return this.open && (! remote || this.matches.length > 0);
            },

            get clearable() {
                return this.id !== '' || (remote && this.text !== '');
            },

            // Follow changes made outside this control, such as "Clear all filters".
            sync() {
                if (! remote) {
                    if (! this.open) this.text = this.label();
                } else if (this.id === '' && this.chosen !== '') {
                    this.chosen = this.text = '';
                }
            },

            focus() {
                if (! remote) this.open = true;
                this.$el.select();
            },

            type() {
                this.open = true;
                this.active = 0;
                if (remote) this.suggest();
                if (this.text.trim() === '') {
                    this.id = '';
                    if (remote) this.chosen = '';
                }
            },

            suggest() {
                clearTimeout(this.timer);
                const term = this.text.trim();
                if (term === '') {
                    this.suggestions = [];
                    return;
                }
                this.timer = setTimeout(async () => {
                    this.suggestions = await this.$wire.suggestSpecies(term);
                    this.active = 0;
                }, SUGGEST_DELAY);
            },

            choose(item) {
                if (remote) {
                    this.chosen = item.name;
                    this.suggestions = [];
                }
                this.id = item.id;
                this.text = item.name;
                this.open = false;
            },

            clear() {
                this.id = this.text = '';
                this.active = 0;
                if (remote) {
                    this.chosen = '';
                    this.suggestions = [];
                } else {
                    this.open = true;
                }
                this.$refs.input.focus();
            },

            close() {
                this.open = false;
                this.text = this.label();
            },

            move(step) {
                const count = this.matches.length;
                if (! remote || count) this.open = true;
                if (! count) return;
                this.active = (this.active + step + count) % count;
                this.$nextTick(() => this.$refs.list.querySelectorAll('li')[this.active]?.scrollIntoView({ block: 'nearest' }));
            },

            pick() {
                const item = this.matches[this.active];
                if (this.open && item) this.choose(item);
            },
        };
    });
});
