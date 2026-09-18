"use strict";
(self["webpackChunklinda_backend"] = self["webpackChunklinda_backend"] || []).push([["resources_js_views_Profile_vue"],{

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=script&lang=js":
/*!********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=script&lang=js ***!
  \********************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _services_auth_login__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @services/auth/login */ "./resources/js/services/auth/login.js");
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  name: "auth.company.edit",
  mounted: function mounted() {
    this.startProfile();
  },
  methods: {
    trackLocation: function trackLocation() {
      return _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
        return _regenerator().w(function (_context) {
          while (1) switch (_context.n) {
            case 0:
              return _context.a(2);
          }
        }, _callee);
      }))();
    },
    startProfile: function startProfile() {
      var _this = this;
      return _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2() {
        var res;
        return _regenerator().w(function (_context2) {
          while (1) switch (_context2.n) {
            case 0:
              _this.id = _this.$route.params.id;
              _context2.n = 1;
              return _services_auth_login__WEBPACK_IMPORTED_MODULE_0__["default"].me();
            case 1:
              res = _context2.v;
              _this.name = res.name;
              _this.email = res.email;
              _this.address = res.address;
              _this.city = res.city;
              _this.zip_code = res.zip_code;
              _this.latitude = res.latitude;
              _this.longitude = res.longitude;
              _this.password = "";
              _this.imageurl = res.image_url;
            case 2:
              return _context2.a(2);
          }
        }, _callee2);
      }))();
    },
    resetError: function resetError() {
      this.errors = {
        name: [],
        password: [],
        email: [],
        file: [],
        address: [],
        city: [],
        zip_code: [],
        latitude: [],
        longitude: []
      };
    },
    addbrand: function () {
      var _addbrand = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3() {
        var formdata, res, fileData;
        return _regenerator().w(function (_context3) {
          while (1) switch (_context3.n) {
            case 0:
              this.resetError();
              if (!this.$refs.form.validate()) {
                _context3.n = 2;
                break;
              }
              this.btnloading = true;
              formdata = new FormData();
              formdata.append("name", this.name);
              formdata.append("email", this.email);
              formdata.append("address", this.address);
              formdata.append("city", this.city);
              formdata.append("zip_code", this.zip_code);
              formdata.append("latitude", this.latitude);
              formdata.append("longitude", this.longitude);
              if (this.password) {
                formdata.append("password", this.password);
              }
              if (this.image.size) {
                formdata.append("file", this.image);
              }
              this.btnloading = false;
              _context3.n = 1;
              return _services_auth_login__WEBPACK_IMPORTED_MODULE_0__["default"].updateProfile(formdata, this.id);
            case 1:
              res = _context3.v;
              if (!res.status) {
                if (res.data.name) {
                  this.errors.name = res.data.name;
                }
                if (res.data.email) {
                  this.errors.email = res.data.email;
                }
                if (res.data.password) {
                  this.errors.password = res.data.password;
                }
                if (res.data.file) {
                  this.errors.file = res.data.file;
                }
                if (res.data.address) {
                  this.errors.address = res.data.address;
                }
                if (res.data.city) {
                  this.errors.city = res.data.city;
                }
                if (res.data.zip_code) {
                  this.errors.zip_code = res.data.zip_code;
                }
                if (res.data.latitude) {
                  this.errors.latitude = res.data.latitude;
                }
                if (res.data.longitude) {
                  this.errors.longitude = res.data.longitude;
                }
                //errors here
              } else {
                //suuccess here
                if (this.image.size) {
                  fileData = new FormData();
                  fileData.append("ref_id", res.data.id);
                  fileData.append("table_name", "users");
                  fileData.append("type", "1");
                  fileData.append("attachements[0]", this.image);
                  // await fileservice.create(fileData);
                }
                this.startProfile();
              }
            case 2:
              return _context3.a(2);
          }
        }, _callee3, this);
      }));
      function addbrand() {
        return _addbrand.apply(this, arguments);
      }
      return addbrand;
    }()
  },
  data: function data() {
    return {
      name: "",
      id: 0,
      email: "",
      password: "",
      address: '',
      city: '',
      zip_code: '',
      latitude: '',
      longitude: '',
      imageurl: "",
      errors: {
        name: [],
        email: [],
        password: [],
        file: [],
        address: [],
        city: [],
        zip_code: [],
        latitude: [],
        longitude: []
      },
      image: {},
      loading: false,
      btnloading: false,
      rules: {
        required: function required(value) {
          return !!value || "Required.";
        }
      }
    };
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=template&id=25b9215a":
/*!*******************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=template&id=25b9215a ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* binding */ render),
/* harmony export */   "staticRenderFns": () => (/* binding */ staticRenderFns)
/* harmony export */ });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "elevation-10"
  }, [_c("v-row", {
    staticClass: "pa-10 rounded",
    attrs: {
      "no-gutters": ""
    }
  }, [_c("v-col", {
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-form", {
    ref: "form",
    attrs: {
      "lazy-validation": ""
    },
    model: {
      value: _vm.loading,
      callback: function callback($$v) {
        _vm.loading = $$v;
      },
      expression: "loading"
    }
  }, [_c("v-row", [_c("v-col", {
    staticClass: "pb-0",
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      rules: [_vm.rules.required],
      "error-messages": _vm.errors.name,
      label: "Full Name"
    },
    model: {
      value: _vm.name,
      callback: function callback($$v) {
        _vm.name = $$v;
      },
      expression: "name"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "pb-0",
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      rules: [_vm.rules.required],
      "error-messages": _vm.errors.email,
      label: "Email"
    },
    model: {
      value: _vm.email,
      callback: function callback($$v) {
        _vm.email = $$v;
      },
      expression: "email"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "pb-0",
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      "error-messages": _vm.errors.password,
      label: "Password",
      type: "password",
      autocomplete: "new-password"
    },
    model: {
      value: _vm.password,
      callback: function callback($$v) {
        _vm.password = $$v;
      },
      expression: "password"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "pb-0",
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-file-input", {
    attrs: {
      "show-size": "",
      "error-messages": _vm.errors.file,
      accept: "image/png, image/jpeg, image/bmp",
      label: "Title Image",
      rules: [_vm.rules.required],
      "truncate-length": "15"
    },
    model: {
      value: _vm.image,
      callback: function callback($$v) {
        _vm.image = $$v;
      },
      expression: "image"
    }
  }), _vm._v(" "), _c("v-img", {
    attrs: {
      "lazy-src": _vm.imageurl,
      "max-height": "100",
      "max-width": "150",
      contain: "",
      src: _vm.imageurl
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "pb-0",
    attrs: {
      cols: "12",
      sm: "12"
    }
  }, [_c("v-btn", {
    attrs: {
      color: "secondary",
      elevation: "1",
      large: "",
      raised: "",
      loading: _vm.btnloading,
      disabled: _vm.btnloading
    },
    on: {
      click: _vm.addbrand
    }
  }, [_vm._v("Save")])], 1)], 1)], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./resources/js/views/Profile.vue":
/*!****************************************!*\
  !*** ./resources/js/views/Profile.vue ***!
  \****************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Profile.vue?vue&type=template&id=25b9215a */ "./resources/js/views/Profile.vue?vue&type=template&id=25b9215a");
/* harmony import */ var _Profile_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Profile.vue?vue&type=script&lang=js */ "./resources/js/views/Profile.vue?vue&type=script&lang=js");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! !../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */
;
var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Profile_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__.render,
  _Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/Profile.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/js/views/Profile.vue?vue&type=script&lang=js":
/*!****************************************************************!*\
  !*** ./resources/js/views/Profile.vue?vue&type=script&lang=js ***!
  \****************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Profile_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./Profile.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Profile_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/Profile.vue?vue&type=template&id=25b9215a":
/*!**********************************************************************!*\
  !*** ./resources/js/views/Profile.vue?vue&type=template&id=25b9215a ***!
  \**********************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Profile_vue_vue_type_template_id_25b9215a__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./Profile.vue?vue&type=template&id=25b9215a */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Profile.vue?vue&type=template&id=25b9215a");


/***/ })

}]);