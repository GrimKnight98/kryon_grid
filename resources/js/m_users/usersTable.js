export default function userTable(usersData) {
    return {
        users: usersData,
        filters: {
            name: '',
            email: '',
            user_type: ''
        },
        selectedUser: null,

        // paginación
        currentPage: 1,
        perPage: 5,

        // aplicar filtros
        filteredUsers() {
            return this.users.filter(user => {
                return (
                    (this.filters.name === '' || user.name.toLowerCase().includes(this.filters.name.toLowerCase())) &&
                    (this.filters.email === '' || user.email.toLowerCase().includes(this.filters.email.toLowerCase())) &&
                    (this.filters.user_type === '' || user.user_type === this.filters.user_type)
                )
            })
        },

        // usuarios de la página actual
        paginatedUsers() {
            const start = (this.currentPage - 1) * this.perPage;
            const end = start + this.perPage;
            return this.filteredUsers().slice(start, end);
        },

        // total de páginas
        get totalPages() {
            return Math.ceil(this.filteredUsers().length / this.perPage) || 1;
        },

        clearFilters() {
            this.filters = { name: '', email: '', user_type: '' };
            this.currentPage = 1;
        }
    }
}
