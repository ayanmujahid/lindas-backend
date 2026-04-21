<template>
	<div>
		<v-row no-gutters class="pa-10 rounded">
			<v-col cols="12" sm="12">
				<v-form ref="form" v-model="loading" lazy-validation>
                    <v-card class="pa-10 ma-2">
                        <v-card-title>Home Page Setting</v-card-title>
                        
                        <v-card class="pa-10 ma-2">
                            <v-card-title>Right Nav</v-card-title>
                            <v-card-text>
                                <v-row v-for="(slideritem, slideritemK) in slideritems" :key="slideritemK">
                                    <v-col cols="12" class="pa-2 ma-2" style="border: 1px solid #ccc; box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);">
                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.link"
                                                label="Link"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.text"
                                                label="Text"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0 ma-2">
                                            <!-- <v-file-input accept="image/png, image/jpeg, image/bmp" v-model="slideritem.homeimage" label="Main Image" ></v-file-input> -->
                                            <v-file-input accept="image/png, image/jpeg, image/bmp" @change="uploadFile($event, slideritemK)"></v-file-input>
                                            <v-img
                                                :lazy-src="slideritem.homeimageurl"
                                                max-height="100"
                                                max-width="150"
                                                contain
                                                :src="slideritem.homeimageurl"
                                            ></v-img>
                                        </v-col>
                                        
                                        <v-card
                                            class="d-flex justify-end mb-6"
                                            flat
                                            tile
                                            >
                                                <v-btn color="error " fab x-small dark @click="deleteSliderItem(menuitemK)">
                                                    <v-icon>mdi-delete-outline</v-icon>
                                                </v-btn>
                                        </v-card>
                                    </v-col>
                                </v-row>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-btn class="float-end" color="info" elevation="1" @click="addSliderItem">Add Tier</v-btn>
                                </v-col>
                            </v-card-text>
                        </v-card>

                        <v-card class="pa-10 ma-2">
                            <v-card-title>Horizontal Nav</v-card-title>
                            <v-card-text>
                                <v-row v-for="(slideritem, slideritemK) in horizontalitems" :key="slideritemK">
                                    <v-col cols="12" class="pa-2 ma-2" style="border: 1px solid #ccc; box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);">
                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.link"
                                                label="Link"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.text"
                                                label="Text"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0 ma-2">
                                            <!-- <v-file-input accept="image/png, image/jpeg, image/bmp" v-model="slideritem.homeimage" label="Main Image" ></v-file-input> -->
                                            <v-file-input accept="image/png, image/jpeg, image/bmp" @change="horizontalitems_uploadFile($event, slideritemK)"></v-file-input>
                                            <v-img
                                                :lazy-src="slideritem.homeimageurl"
                                                max-height="100"
                                                max-width="150"
                                                contain
                                                :src="slideritem.homeimageurl"
                                            ></v-img>
                                        </v-col>
                                        
                                        <v-card
                                            class="d-flex justify-end mb-6"
                                            flat
                                            tile
                                            >
                                                <v-btn color="error " fab x-small dark @click="deleteHorizontalItem(menuitemK)">
                                                    <v-icon>mdi-delete-outline</v-icon>
                                                </v-btn>
                                        </v-card>
                                    </v-col>
                                </v-row>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-btn class="float-end" color="info" elevation="1" @click="addHorizontalItem">Add Tier</v-btn>
                                </v-col>
                            </v-card-text>
                        </v-card>


                        <v-card class="pa-10 ma-2">
                            <v-card-title>Mid Nav</v-card-title>
                            <v-card-text>
                                <v-row v-for="(slideritem, slideritemK) in miditems" :key="slideritemK">
                                    <v-col cols="12" class="pa-2 ma-2" style="border: 1px solid #ccc; box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);">
                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.link"
                                                label="Link"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0">
                                            <v-text-field
                                                v-model="slideritem.text"
                                                label="Text"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" sm="12" class="pb-0 ma-2">
                                            <!-- <v-file-input accept="image/png, image/jpeg, image/bmp" v-model="slideritem.homeimage" label="Main Image" ></v-file-input> -->
                                            <v-file-input accept="image/png, image/jpeg, image/bmp" @change="miditems_uploadFile($event, slideritemK)"></v-file-input>
                                            <v-img
                                                :lazy-src="slideritem.homeimageurl"
                                                max-height="100"
                                                max-width="150"
                                                contain
                                                :src="slideritem.homeimageurl"
                                            ></v-img>
                                        </v-col>
                                        
                                        <v-card
                                            class="d-flex justify-end mb-6"
                                            flat
                                            tile
                                            >
                                                <v-btn color="error " fab x-small dark @click="deleteMidItem(menuitemK)">
                                                    <v-icon>mdi-delete-outline</v-icon>
                                                </v-btn>
                                        </v-card>
                                    </v-col>
                                </v-row>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-btn class="float-end" color="info" elevation="1" @click="addMidItem">Add Tier</v-btn>
                                </v-col>
                            </v-card-text>
                        </v-card>
                        
                    </v-card>


                    <!-- <v-card class="pa-2 ma-2">
                        <v-card-title>Subscription popup</v-card-title>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.subscription_heading1"
                                        :error-messages="errors.subscription_heading1"
                                        label="Popup Text"
                                        hint="<h4>We are giving you</h4><h3>10% Off</h3><h4>On your Order</h4><p class='text-center mt-4'>Enter your details for exclusive offer</p>"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card> -->


                    <v-card class="pa-2 ma-2">
                        <v-card-title>Details</v-card-title>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.contact"
                                        :error-messages="errors.contact"
                                        label="Contact"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.email"
                                        :error-messages="errors.email"
                                        label="Email"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.description"
                                        :error-messages="errors.description"
                                        label="Small Description"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.instagram"
                                        :error-messages="errors.instagram"
                                        label="Instagram"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.linkedin"
                                        :error-messages="errors.linkedin"
                                        label="Linkedin"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.twitter"
                                        :error-messages="errors.twitter"
                                        label="Twitter"
                                    ></v-text-field>
                                </v-col>
                                <v-col cols="12" sm="12" class="pb-0">
                                    <v-text-field
                                        v-model="form.youtube"
                                        :error-messages="errors.youtube"
                                        label="Youtube"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
<!-- 
                    <v-card class="mt-4">
                        <v-card-title>Home Page Setting</v-card-title>
                        <v-card-text>
                            <v-row>
                                
                            </v-row>
                        </v-card-text>
                    </v-card> -->


                    <v-row >
                        <v-col cols="12" sm="12" class="mt-2" >
                            <v-btn
                            color="secondary"
                            elevation="1"
                            large
                            raised
                            @click="addSetting"
                            :loading="btnloading"
                            :disabled="btnloading"
                            >Save</v-btn>
                        </v-col>
                    </v-row>
				</v-form>
			</v-col>
		</v-row>
	</div>
</template>


<script>
import service from "@services/auth/default";
const brandservice = new service('settings')
import otherrequestservice from "@services/auth/otherrequests";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

export default {
    name: "auth.setting",
    watch: {
    },
    async mounted() 
    {
        var res = await brandservice.getlist()
       
        if(res.status)
        {
            if(res.setting.website_details){
                this.form =  (res.setting.website_details?JSON.parse(res.setting.website_details):[])
                // {
                //     contact: (res.website_details.contact ? res.website_details.contact : ''),
                //     email: (res.website_details.email ? res.website_details.email : ''),
                //     description: (res.website_details.description ? res.website_details.description : ''),
                //     instagram: (res.website_details.instagram ? res.website_details.instagram : ''),
                //     linkedin: (res.website_details.linkedin ? res.website_details.linkedin : ''),
                //     twitter: (res.website_details.twitter ? res.website_details.twitter : ''),
                //     youtube: (res.website_details.youtube ? res.website_details.youtube : ''),           
                // }
            }
            
            if(res.setting.slider_items)
            {
                this.slideritems = (res.setting.slider_items?JSON.parse(res.setting.slider_items):[])
            }
            if(res.setting.horizontal_items)
            {
                this.horizontalitems = (res.setting.horizontal_items?JSON.parse(res.setting.horizontal_items):[])
            }
            if(res.setting.mid_items)
            {
                this.miditems = (res.setting.mid_items?JSON.parse(res.setting.mid_items):[])
            }
        }
        this.bread.push({
            text: "Add",
            to: { name: "auth.setting.add" },
            disabled: false,
            exact: true,
        })
    },
    methods: {
        resetError() {
            this.errors = {
                
            }
        },
        // For Slider Items
        addSliderItem(){
            this.slideritems.push({
                link: '',
                text: '',
                homeimageurl: '',
                homeimage: undefined,
            })
        },
        deleteSliderItem(index){
            this.slideritems.splice(index, 1);
        },
        async uploadFile(ev, index){
            if(ev){
                var formData = new FormData();
                formData.append('file', ev)
                const data = await otherrequestservice.post('custom/upload-home-images', formData).then(e=>e.data)
                this.slideritems[index].homeimageurl = data.url
            }
        },
        // For Horizontal Items
        addHorizontalItem(){
            this.horizontalitems.push({
                link: '',
                text: '',
                homeimageurl: '',
                homeimage: undefined,
            })
        },
        deleteHorizontalItem(index){
            this.horizontalitems.splice(index, 1);
        },
        async horizontalitems_uploadFile(ev, index){
            if(ev){
                var formData = new FormData();
                formData.append('file', ev)
                const data = await otherrequestservice.post('custom/upload-home-images', formData).then(e=>e.data)
                this.horizontalitems[index].homeimageurl = data.url
            }
        },
        // For Mid Items
        addMidItem(){
            this.miditems.push({
                link: '',
                text: '',
                homeimageurl: '',
                homeimage: undefined,
            })
        },
        deleteMidItem(index){
            this.miditems.splice(index, 1);
        },
        async miditems_uploadFile(ev, index){
            if(ev){
                var formData = new FormData();
                formData.append('file', ev)
                const data = await otherrequestservice.post('custom/upload-home-images', formData).then(e=>e.data)
                this.miditems[index].homeimageurl = data.url
            }
        },
        addSetting: async function () {
            this.resetError()
            if (this.$refs.form.validate()) {
                this.btnloading = true;
                var formdata = new FormData();
                formdata.append("slider_items", JSON.stringify(this.slideritems));
                formdata.append("horizontal_items", JSON.stringify(this.horizontalitems));
                formdata.append("mid_items", JSON.stringify(this.miditems));
                formdata.append("website_details", JSON.stringify(this.form));
              
                this.btnloading = false;

                
                var res = await brandservice.create(formdata)

                if (!res.status) {
                    // if (res.setting.subscription_heading1) {
                    //     this.errors.homeimageurl = res.data.subscription_heading1
                    // }
                } else {
                     // Clear any errors or reset component state
                    // this.errors = {
                    //     subscription_heading1: ''
                    // };

                    // Navigate to the desired route
                    this.$router.go();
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
            slideritems: [{
                link: '',
                text:'',
                homeimageurl: '',
                homeimage: undefined,
            }],
            horizontalitems: [{
                link: '',
                text:'',
                homeimageurl: '',
                homeimage: undefined,
            }],
            miditems: [{
                link: '',
                text:'',
                homeimageurl: '',
                homeimage: undefined,
            }],
            initialCategory: 0,
            settingclass: [],
            coupons: [],
            editor: ClassicEditor,
            form: {
                contact: '',
                email: '',
                description: '',
                instagram: '',
                linkedin: '',
                twitter: '',
                youtube: '',
            },
            errors: {
                contact: [],
                email: [],
                description: [],
                instagram: [],
                linkedin: [],
                twitter: [],
                youtube: [],
            },
            bread: [
                {
                    text: "Dashboard",
                    to: { name: "auth.dashboard" },
                    disabled: false,
                    exact: true,
                },
                {
                    text: "Setting",
                    to: { name: "auth.setting" },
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