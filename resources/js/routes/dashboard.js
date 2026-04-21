import admin from '@/middleware/admin'
export default [
	{
        path: '/dashboard',
        name: 'auth.panel',
        component: () => import('@/views/Panel.vue'),
    },
    {
        path: '/panel',
        name: 'auth.dashboard',
        redirect: { name: 'auth.panel' }
    },
    {
        path: '/profile',
        name: 'auth.profile',
        component: () => import('@/views/Profile.vue'),
    },
    {
        path: '/users/',
        name: 'auth.users',
        component: ()=> import('@/views/User/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/User/List.vue'),
                name: 'auth.users.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/User/Add.vue'),
                name: 'auth.users.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/User/Edit.vue'),
                name: 'auth.users.edit'
            }
        ],
        beforeEnter: admin,
    },
    {
        path: '/products/',
        name: 'auth.products',
        component: ()=> import('@/views/Product/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Product/List.vue'),
                name: 'auth.products.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/Product/Form.vue'),
                name: 'auth.products.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/Product/Form.vue'),
                name: 'auth.products.edit'
            }
        ],
        beforeEnter: admin,
    },
    {
        path: '/discounts/',
        name: 'auth.discounts',
        component: ()=> import('@/views/Discounts/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Discounts/List.vue'),
                name: 'auth.discounts.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/Discounts/Form.vue'),
                name: 'auth.discounts.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/Discounts/Form.vue'),
                name: 'auth.discounts.edit'
            }
        ],
        beforeEnter: admin,
    },
    {
        path: '/orders/',
        name: 'auth.orders',
        component: ()=> import('@/views/Order/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Order/List.vue'),
                name: 'auth.orders.listing'
            },
            {
                path: 'view/:id',
                component: ()=> import('@/views/Order/View.vue'),
                name: 'auth.orders.view'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/inquiries/',
        name: 'auth.inquiries',
        component: ()=> import('@/views/Inquiry/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Inquiry/List.vue'),
                name: 'auth.inquiries.listing'
            },
            {
                path: 'view/:id',
                component: ()=> import('@/views/Inquiry/View.vue'),
                name: 'auth.inquiries.view'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/categories/',
        name: 'auth.categories',
        component: ()=> import('@/views/Category/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Category/List.vue'),
                name: 'auth.categories.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/Category/Form.vue'),
                name: 'auth.categories.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/Category/Form.vue'),
                name: 'auth.categories.edit'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/quantity-discounts/',
        name: 'auth.quantitydiscounts',
        component: ()=> import('@/views/QuantityDiscountsTier/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/QuantityDiscountsTier/List.vue'),
                name: 'auth.quantitydiscounts.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/QuantityDiscountsTier/Form.vue'),
                name: 'auth.quantitydiscounts.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/QuantityDiscountsTier/Form.vue'),
                name: 'auth.quantitydiscounts.edit'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/menus/',
        name: 'auth.menus',
        component: ()=> import('@/views/Menus/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Menus/List.vue'),
                name: 'auth.menus.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/Menus/Form.vue'),
                name: 'auth.menus.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/Menus/Form.vue'),
                name: 'auth.menus.edit'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/coupons/',
        name: 'auth.coupons',
        component: ()=> import('@/views/Coupons/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Coupons/List.vue'),
                name: 'auth.coupons.listing'
            },
            {
                path: 'add',
                component: ()=> import('@/views/Coupons/Form.vue'),
                name: 'auth.coupons.add'
            },
            {
                path: 'edit/:id',
                component: ()=> import('@/views/Coupons/Form.vue'),
                name: 'auth.coupons.edit'
            },
        ],
        beforeEnter: admin,
    },
    {
        path: '/reviews/',
        name: 'auth.reviews',
        component: ()=> import('@/views/Reviews/Main.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Reviews/List.vue'),
                name: 'auth.reviews.listing'
            }
        ],
        beforeEnter: admin,
    },
    {
        path: '/settings/',
        name: 'auth.settings',
        component: ()=> import('@/views/Setting.vue'),
        children: [
            {
                path: '',
                component: ()=> import('@/views/Setting.vue'),
                name: 'auth.settings'
            },
        ],
        beforeEnter: admin,
    },
];
