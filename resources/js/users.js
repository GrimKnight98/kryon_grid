export function userTable(users) {
    return {
        users: users,
        filters: { name: '', email: '', user_type: '' },
        selectedUser: null,
        deteleModal: false,
        filteredUsers() {
            return this.users.filter(user => {
                return (!this.filters.name || user.name.toLowerCase().includes(this.filters.name.toLowerCase()))
                    && (!this.filters.email || user.email.toLowerCase().includes(this.filters.email.toLowerCase()))
                    && (!this.filters.user_type || user.user_type === this.filters.user_type);
            });
        },
        clearFilters() {
            this.filters = { name: '', email: '', role: '' };
        },
        openDeleteModal()
        {
            this.deteleModal = true;
        },
        closeDeleteModal(){
            globalThis.deteleModal = false
        }

    }
}
