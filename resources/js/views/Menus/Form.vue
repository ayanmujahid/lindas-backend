<template>
    <div class="elevation-10">
        <v-breadcrumbs :items="bread">
            <template v-slot:divider>
                <v-icon>mdi-forward</v-icon>
            </template>
        </v-breadcrumbs>
        <v-row no-gutters class="pa-10 rounded">
            <v-col cols="12" sm="12">
                <v-form ref="form" v-model="loading" lazy-validation>
                    <v-row>
                        <v-col cols="6" sm="6" class="pb-0">
                            <v-text-field v-model="form.title" :error-messages="errors.title" label="Title" :rules="[rules.required]"></v-text-field>
                        </v-col>
                        <v-col cols="6" sm="6" class="pb-0">
                            <v-text-field v-model="form.priority" :rules="[rules.required]" :error-messages="errors.priority"
                                label="Priority" type="number" hint="Must be a unique value. Form will not be submitted if this value is not unique."></v-text-field>
                        </v-col>
                        <v-col cols="6" sm="6" class="pb-0">
                            <v-select
                                v-model="form.category_id"
                                :items="categories"
                                label="Select Category"
                                item-text="name"
                                item-value="id"
                                :rules="[rules.required]"
                            ></v-select>
                        </v-col>
                        
                        <v-col cols="6" sm="6" class="pb-0">
                            <v-text-field v-model="form.uri" :error-messages="errors.uri"
                                label="URI" hint="If this field is left empty, a category value will be considered."></v-text-field>
                        </v-col>
                        
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-simple-table>
                                <template v-slot:default>
                                    <thead>
                                        <tr>
                                            <th class="text-left">
                                                Category
                                            </th>
                                            <th class="text-left">
                                                Periority
                                            </th>
                                            <th class="text-left"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(menuitem, menuitemK) in menuitems" :key="menuitemK">
                                            <td>
                                                <!-- <v-text-field type="number" min="1" v-model="menuitem.category" :rules="[rules.required]" ></v-text-field> -->
                                                <v-select
                                                    v-model="menuitem.category_id"
                                                    :items="categories"
                                                    label="Select Category"
                                                    item-text="name"
                                                    item-value="id"
                                                    :rules="[rules.required]"
                                                ></v-select>
                                            </td>
                                            <td>
                                                <v-text-field type="number" min="1" max="100" v-model="menuitem.priority" :rules="[rules.required]"></v-text-field>
                                            </td>
                                            <td>
                                                <v-btn color="error" fab x-small dark @click="deleteMenuItem(menuitemK)">
                                                    <v-icon>mdi-delete-outline</v-icon>
                                                </v-btn>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                            </v-simple-table>
                        </v-col>
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-btn class="float-end" color="info" elevation="1" @click="addMenuItem">Add Tier</v-btn>
                        </v-col>

                        <v-col cols="12" sm="12" class="pb-0">
                            <v-checkbox v-model="form.is_active" :label="`Published?`"></v-checkbox>
                        </v-col>
                        
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-btn color="secondary" elevation="1" large raised @click="addpermission" :loading="btnloading"
                                :disabled="btnloading">{{ form.id > 0 ? 'Update' : 'Add' }}</v-btn>
                        </v-col>

                    </v-row>

                </v-form>
            </v-col>
        </v-row>
    </div>
</template>

<script>
import service from "@services/auth/default";
const brandservice = new service('menus')
import otherrequestservice from "@services/auth/otherrequests";

export default {
    name: "auth.menus.add",
    watch: {
    },
    async mounted() {
        const categories = await otherrequestservice.get('categories-parents').then(e=>e.data.data)
        this.categories = categories;
        
        if (this.$route.params.id) {
            var res = await brandservice.get(this.form.id)
            this.menuitems = (res.menuitems?res.menuitems:[])

            this.initialCategory = (res.category_id?res.category_id:0)
            this.form = {
                title: (res.title ? res.title : ''),
                priority: (res.priority ? res.priority : ''),
                uri: (res.priority ? res.uri : ''),
                category_id: (res.category_id?res.category_id:0),
                is_active: (res.is_active == 1 ? true : false),
                id: this.$route.params.id,
            }
            this.bread.push({
                text: "Edit",
                to: { name: "auth.menus.edit", params: { id: this.$route.params.id } },
                disabled: false,
                exact: true,
            })
        } else {
            this.bread.push({
                text: "Add",
                to: { name: "auth.menus.add" },
                disabled: false,
                exact: true,
            })
        }
    },
    methods: {
        resetError() {
            this.errors = {
                title: [],
                priority: [],
                is_active: [],
                category_id: [],
                uri: [],
            }
        },
        addpermission: async function () {
            this.resetError()
            if (this.$refs.form.validate()) {
                this.btnloading = true;
                var formdata = new FormData();
                formdata.append("title", this.form.title);
                formdata.append("priority", this.form.priority);
                formdata.append("uri", this.form.uri);
                formdata.append("category_id", this.form.category_id);
                formdata.append("menu_items", JSON.stringify(this.menuitems));
                formdata.append("is_active", (this.form.is_active == true ? 1 : 0));
                
                this.btnloading = false;
                if (this.form.id > 0) {
                    var res = await brandservice.update(formdata, this.form.id)
                } else {
                    var res = await brandservice.create(formdata)
                }
                if (!res.status) {
                    if (res.data.title) {
                        this.errors.title = res.data.title
                    }
                    if (res.data.priority) {
                        this.errors.priority = res.data.priority
                    }
                    if (res.data.is_active) {
                        this.errors.is_active = res.data.is_active
                    }
                    if (res.data.is_active) {
                        this.errors.uri = res.data.uri
                    }
                    //errors here
                } else {
                    //suuccess here
                    this.$router.push({ name: "auth.menus.listing" });
                }
            }
        },
        addMenuItem(){
            this.menuitems.push({
                category_id: null,
                priority:'',
            })
        },
        deleteMenuItem(index){
            this.menuitems.splice(index, 1);
        },
        updateValudCategory(e){
            this.form.category_id = e
        }
    },
    computed: {
        user() {
            return this.$store.getters.loggedInUser;
        },
    },
    data() {
        return {
            menuitems: [],
            getmenuitems: [],
            initialCategory: 0,
            categories: [],
            form: {
                id: (this.$route.params.id ? this.$route.params.id : 0),
                title: '',
                priority: '',
                uri: '',
                category_id: 0,
                is_active: true,
            },
            errors: {
                title: [],
                priority: [],
                uri: [],
                is_active: [],
                category_id: [],
            },
            bread: [
                {
                    text: "Dashboard",
                    to: { name: "auth.dashboard" },
                    disabled: false,
                    exact: true,
                },
                {
                    text: "Menus",
                    to: { name: "auth.menus.listing" },
                    disabled: false,
                    exact: true,
                }
            ],
            loading: false,
            btnloading: false,
            rules: {
                required: (value) => !!value || "Required.",
            },
        };
    },
};
</script>