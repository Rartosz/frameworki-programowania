/** Pokazuje komunikat zapisany funkcją flash() na poprzedniej stronie. */
export default () => ({
    message: null,

    init() {
        this.message = sessionStorage.getItem('flash');
        sessionStorage.removeItem('flash');

        if (this.message) {
            setTimeout(() => (this.message = null), 4000);
        }
    },
});
