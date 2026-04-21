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
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-text-field v-model="form.tier_name" :error-messages="errors.tier_name" label="Tier Name"></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-simple-table>
                                <template v-slot:default>
                                    <thead>
                                        <tr>
                                            <th class="text-left">
                                                Quantity
                                            </th>
                                            <th class="text-left">
                                                Discount %
                                            </th>
                                            <th class="text-left"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(clipart, clipartK) in cliparts" :key="clipartK">
                                            <td>
                                                <v-text-field type="number" min="1" v-model="clipart.qty" :rules="[rules.required]" ></v-text-field>
                                            </td>
                                            <td>
                                                <v-text-field type="number" min="1" max="100" v-model="clipart.discount" :rules="[rules.required]" ></v-text-field>
                                            </td>
                                            <td>
                                                <v-btn color="error" fab x-small dark @click="deleteClipArt(variantsK)">
                                                    <v-icon>mdi-delete-outline</v-icon>
                                                </v-btn>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                            </v-simple-table>
                        </v-col>
                        <v-col cols="12" sm="12" class="pb-0">
                            <v-btn class="float-end" color="info" elevation="1" @click="addClipArt">Add Tier</v-btn>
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
const brandservice = new service('quantity-discounts-tiers')
import otherrequestservice from "@services/auth/otherrequests";

export default {
    name: "auth.quantitydiscounts.add",
    watch: {
    },
    async mounted() {
        
        if (this.$route.params.id) {
            var res = await brandservice.get(this.form.id)
            this.initialCategory = (res.parent_id?res.parent_id:0)
            this.form = {
                tier_name: (res.tier_name ? res.tier_name : ''),
                id: this.$route.params.id,
            }
            this.cliparts = (res.tier_data?JSON.parse(res.tier_data):[])
            this.bread.push({
                text: "Edit",
                to: { name: "auth.quantitydiscounts.edit", params: { id: this.$route.params.id } },
                disabled: false,
                exact: true,
            })
        } else {
            this.bread.push({
                text: "Add",
                to: { name: "auth.quantitydiscounts.add" },
                disabled: false,
                exact: true,
            })
        }
    },
    methods: {
        resetError() {
            this.errors = {
                tier_name: [],
            }
        },
        addpermission: async function () {
            this.resetError()
            if (this.$refs.form.validate()) {
                this.btnloading = true;
                var formdata = new FormData();
                formdata.append("tier_name", this.form.tier_name);
                formdata.append("tier_data", JSON.stringify(this.cliparts));
                this.btnloading = false;

                if (this.form.id > 0) {
                    var res = await brandservice.update(formdata, this.form.id)
                } else {
                    var res = await brandservice.create(formdata)
                }
                if (!res.status) {
                    if (res.data.name) {
                        this.errors.name = res.data.name
                    }
                } else {
                    //suuccess here
                    this.$router.push({ name: "auth.quantitydiscounts.listing" });
                }
            }
        },
        addClipArt(){
            this.cliparts.push({
                qty: 0,
                discount: 0,
            })
        },
        deleteClipArt(index){
            this.cliparts.splice(index, 1);
        }
    },
    computed: {
        user() {
            return this.$store.getters.loggedInUser;
        },
    },
    data() {
        return {
            cliparts: [],
            form: {
                id: (this.$route.params.id ? this.$route.params.id : 0),
                tier_name: '',
            },
            errors: {
                tier_name: [],
            },
            bread: [
                {
                    text: "Dashboard",
                    to: { name: "auth.dashboard" },
                    disabled: false,
                    exact: true,
                },
                {
                    text: "Quantity Discounts",
                    to: { name: "auth.quantitydiscounts.listing" },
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