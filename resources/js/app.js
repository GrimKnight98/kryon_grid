import './bootstrap';

import Alpine from 'alpinejs';

import userForm from './m_users/userForm.js';

import usersTable from './m_users/usersTable.js';

import { userTable } from './users.js';
import roleForm from './m_roles/roleForm.js';

window.Alpine = Alpine;
window.userForm = userForm;
window.roleForm = roleForm;
window.userTable = userTable; // Exponemos la función a Alpine

Alpine.start();
