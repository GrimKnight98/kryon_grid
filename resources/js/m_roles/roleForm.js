export default function roleForm() {
    return {
        showCreate:false,
        role_name:'',
        role_code:'',
        role_description:'',

        openModal(){
            this.resetForm();
            this.showCreate = true;
        },
        resetForm(){
            this.role_name='';
            this.role_code='';
            this.role_description='';
        }
    }
}
