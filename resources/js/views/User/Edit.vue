<template>
  <div class="elevation-10">
    <v-breadcrumbs :items="bread">
      <template v-slot:divider>
        <v-icon>mdi-forward</v-icon>
      </template></v-breadcrumbs
    >
<v-row no-gutters  class="pa-10 rounded">
<v-col
cols="12"
sm="12"
>
<v-form
ref="form"
v-model="loading"
lazy-validation
>

<v-row>
<v-col
  cols="12"
  sm="12"
  class="pb-0"
>
  <v-text-field
    v-model="name"
    :rules="[rules.required]"
    :error-messages="errors.name"
    label="Name"
  ></v-text-field>
</v-col>

<v-col
  cols="12"
  sm="12"
  class="pb-0"
>
  <v-text-field
    v-model="phone"
    :rules="[rules.required]"
    :error-messages="errors.phone"
    label="Phone"
  ></v-text-field>
</v-col>

<v-col
  cols="12"
  sm="12"
  class="pb-0"
>
<v-select
    v-model="is_email_verified"
    :items="[
        { text: 'Pending', value: 0 },
        { text: 'Approved', value: 1 }
    ]"
    :rules="[rules.required]"
    :error-messages="errors.is_email_verified"
    label="Verification"
    dense
></v-select>



</v-col>


<v-col
  cols="12"
  sm="12"
  class="pb-0"
>
<v-select
    :items="roles"
    item-text="name"
    item-value="id"
    label="Role*"
    required
    v-model="role_id"
    :error-messages="errors.role_id"
></v-select>
</v-col>


<v-col
  cols="12"
  sm="12"
  class="pb-0"
>
  <v-text-field
    v-model="password"
    :error-messages="errors.password"
    label="Password"
    type="password"
    autocomplete="new-password"
  ></v-text-field>
</v-col>
{{image}}
<v-col cols="12" cm="12" class="pb-0">
<v-file-input
    accept="image/*"
    v-model="image"
    :error-messages="errors.image"
    label="Image"
  ></v-file-input>
</v-col>
<v-col v-if="image_url" cols="12" cm="12" class="pb-0">
  <v-img
    :lazy-src="image_url"
    max-height="150"
    max-width="250"
    :src="image_url"
  ></v-img>
</v-col>
 <v-col
  cols="12"
  sm="12"
  class="pb-0"
>
<v-btn
    color="secondary"
    elevation="1"
    large
    raised
    @click="addbrand"
    :loading="btnloading"
    :disabled="btnloading"
  >Update</v-btn>
</v-col>

</v-row>

</v-form>
</v-col>
</v-row>
  </div>
</template>

<script>
import userervice from "@services/auth/user";
import rolesservice from "@services/auth/roles";
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default {
  name: "auth.users.add",
  async mounted(){
    this.id = this.$route.params.id
    var res = await userervice.get(this.id)
    this.name = res.name
    this.phone = res.phone
    this.email = res.email
    this.is_email_verified = res.is_email_verified
    this.password = res.password
    this.role_id = res.role_id
    this.image_url = res.image_url
    rolesservice.getlist('').then(e=>{
      this.roles=e.data
    })
  },
  methods: {
    resetError(){
        this.errors = {
          name:[],
          phone:[],
          email: [],
          is_email_verified: [],
          password: [],
          role_id: [],
          image: [],
      }
    },
    addbrand: async function () {
        this.resetError()
      if (this.$refs.form.validate()) {
        this.btnloading = true;
        var formdata = new FormData();
        formdata.append("name", this.name);
        formdata.append("email", this.email);
        formdata.append("is_email_verified", this.is_email_verified);
        formdata.append("phone", this.phone);
        if(this.password!=''){
          formdata.append("password", this.password);
        }
        formdata.append("role_id", this.role_id);
        if(this.image){
            formdata.append("image", this.image);
        }
        this.btnloading = false;
        var res = await userervice.update(formdata, this.id)
        if(!res.status){
            if(res.data.name){
                this.errors.name = res.data.name
            }
            if(res.data.email){
                this.errors.email = res.data.email
            }
            if(res.data.is_email_verified){
                this.errors.is_email_verified = res.data.is_email_verified
            }
            if(res.data.password){
                this.errors.password = res.data.password
            }
            if(res.data.role_id){
                this.errors.role_id = res.data.role_id
            }
            if(res.data.image){
                this.errors.image = res.data.image
            }
            if(res.data.phone){
                this.errors.phone = res.data.phone
            }
            //errors here
        }else{
            //suuccess here
            this.$router.push({ name: "auth.users.listing" });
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
      editorConfig: {},
      editor: ClassicEditor,
      name: '',
      phone: '',
      email: '',
      is_email_verified: '',
      password: '',
      role_id: '',
      roles: [],
      image: null,
      image_url: '',
      id: 0,
      errors: {
          name:[],
          phone:[],
          email: [],
          is_email_verified: [],
          password: [],
          role_id: [],
          image: [],
      },
      bread: [
        {
          text: "Dashboard",
          to: { name: "auth.dashboard" },
          disabled: false,
          exact: true,
        },
        {
          text: "User",
          to: { name: "auth.users.listing" },
          disabled: false,
          exact: true,
        },
        {
          text: "Add",
          to: { name: "auth.users.edit", params: {id: this.$route.params.id} },
          disabled: false,
          exact: true,
        },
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
