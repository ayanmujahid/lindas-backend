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
                            <v-text-field v-model="form.coupon_code" :error-messages="errors.coupon_code" label="Coupon Code" :rules="[rules.required]"
                            hint="Must be a Unique code" ></v-text-field>
                        </v-col>
                        <v-col cols="6" sm="6" class="pb-0">
                            <v-text-field v-model="form.discount" :rules="[rules.required]" :error-messages="errors.discount"
                                label="Discount" type="number" hint="This is only % base, write 10, 15, 20 etc only numeric"></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="12" class="pb-0">
                            <v-checkbox v-model="form.status" :label="`Active`"></v-checkbox>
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
const brandservice = new service('coupons')
import otherrequestservice from "@services/auth/otherrequests";

export default {
    name: "auth.coupons.add",
    watch: {
    },
    async mounted() {
        if (this.$route.params.id) {
            var res = await brandservice.get(this.form.id)
            this.form = {
                coupon_code: (res.coupon_code ? res.coupon_code : ''),
                discount: (res.discount ? res.discount : ''),
                status: (res.status == 1 ? true : false),
                id: this.$route.params.id,
            }
            this.bread.push({
                text: "Edit",
                to: { name: "auth.coupons.edit", params: { id: this.$route.params.id } },
                disabled: false,
                exact: true,
            })
        } else {
            this.bread.push({
                text: "Add",
                to: { name: "auth.coupons.add" },
                disabled: false,
                exact: true,
            })
        }
    },
    methods: {
        resetError() {
            this.errors = {
                coupon_code: [],
                discount: [],
                status: [],
            }
        },
        addpermission: async function () {
            this.resetError()
            if (this.$refs.form.validate()) {
                this.btnloading = true;
                var formdata = new FormData();
                formdata.append("coupon_code", this.form.coupon_code);
                formdata.append("discount", this.form.discount);
                formdata.append("status", (this.form.status == true ? 1 : 0));
                
                this.btnloading = false;
                if (this.form.id > 0) {
                    var res = await brandservice.update(formdata, this.form.id)
                } else {
                    var res = await brandservice.create(formdata)
                }
                if (!res.status) {
                    if (res.data.coupon_code) {
                        this.errors.coupon_code = res.data.coupon_code
                    }
                    if (res.data.discount) {
                        this.errors.discount = res.data.discount
                    }
                    if (res.data.status) {
                        this.errors.status = res.data.status
                    }
                } else {
                    //suuccess here
                    this.$router.push({ name: "auth.coupons.listing" });
                }
            }
        },
    },
    computed: {
        user() {
            return this.$store.getters.loggedInUser;
        },
    },
    data() {
        return {
            initialCategory: 0,
            form: {
                id: (this.$route.params.id ? this.$route.params.id : 0),
                coupon_code: '',
                discount: '',
                status: true,
            },
            errors: {
                coupon_code: [],
                discount: [],
                status: [],
            },
            bread: [
                {
                    text: "Dashboard",
                    to: { name: "auth.dashboard" },
                    disabled: false,
                    exact: true,
                },
                {
                    text: "Coupons",
                    to: { name: "auth.coupons.listing" },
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