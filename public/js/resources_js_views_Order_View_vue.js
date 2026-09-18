"use strict";
(self["webpackChunklinda_backend"] = self["webpackChunklinda_backend"] || []).push([["resources_js_views_Order_View_vue"],{

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=script&lang=js":
/*!***********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=script&lang=js ***!
  \***********************************************************************************************************************************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _services_auth_default__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @services/auth/default */ "./resources/js/services/auth/default.js");
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }

var brandservice = new _services_auth_default__WEBPACK_IMPORTED_MODULE_0__["default"]('orders');
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  name: "auth.orders.view",
  watch: {},
  mounted: function mounted() {
    var _this = this;
    return _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
      return _regenerator().w(function (_context) {
        while (1) switch (_context.n) {
          case 0:
            _this.getOrder();
            _this.bread.push({
              text: "View",
              to: {
                name: "auth.orders.view"
              },
              disabled: false,
              exact: true
            });
          case 1:
            return _context.a(2);
        }
      }, _callee);
    }))();
  },
  methods: {
    getOrder: function getOrder() {
      var _this2 = this;
      return _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2() {
        var res;
        return _regenerator().w(function (_context2) {
          while (1) switch (_context2.n) {
            case 0:
              _this2.servicesSelected = [];
              if (!_this2.$route.params.id) {
                _context2.n = 2;
                break;
              }
              _context2.n = 1;
              return brandservice.get(_this2.$route.params.id);
            case 1:
              res = _context2.v;
              console.log(res);
              _this2.user = res.user;
              _this2.orderData = res;
              // this.order = res
              // const serv =  res.services.split(',')
              // for(let i = 0; i < serv.length; i++){
              //     this.servicesSelected.push(parseInt(serv[i]))
              // }
              // this.applicants = JSON.parse(res.applicants)
              _this2.currentStatus = res.status;
            case 2:
              return _context2.a(2);
          }
        }, _callee2);
      }))();
    },
    updateStatus: function updateStatus() {
      var _this3 = this;
      return _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3() {
        var formData;
        return _regenerator().w(function (_context3) {
          while (1) switch (_context3.n) {
            case 0:
              _this3.statusUpdating = true;
              formData = new FormData();
              formData.append('status', _this3.currentStatus);
              _context3.n = 1;
              return brandservice.update(formData, _this3.$route.params.id);
            case 1:
              _context3.n = 2;
              return _this3.getOrder();
            case 2:
              _this3.statusUpdating = false;
            case 3:
              return _context3.a(2);
          }
        }, _callee3);
      }))();
    },
    downloadFile: function downloadFile(fileUrl) {
      window.open(fileUrl, '_blank').focus();
    },
    downloadPDF: function downloadPDF() {
      window.open(this.order.pdf_url, '_blank', 'noreferrer');
    }
  },
  computed: {
    user: function user() {
      return this.$store.getters.loggedInUser;
    }
  },
  data: function data() {
    return {
      user: [],
      servicesSelected: [],
      currentStatus: '',
      statusUpdating: false,
      orderStatuses: [{
        id: 0,
        text: 'new'
      }, {
        id: 1,
        text: 'process'
      }, {
        id: 4,
        text: 'delivered'
      }, {
        id: 7,
        text: 'cancel'
      }],
      servicesArr: [{
        name: 'Express Service',
        selected: false,
        cost: 100,
        cost_aed: 368,
        subname: 'Get your order in 12 Hours'
      }, {
        name: 'Airport Pickup',
        selected: false,
        cost: 50,
        cost_aed: 184,
        subname: 'Pre-book one way airport from DXB airport to anywhere in'
      }, {
        name: 'Travel Insurance',
        selected: false,
        cost: 80,
        cost_aed: 294,
        subname: 'Get travel insurance with your visa'
      }],
      order: {},
      orderData: [],
      applicants: [],
      bread: [{
        text: "Dashboard",
        to: {
          name: "auth.dashboard"
        },
        disabled: false,
        exact: true
      }, {
        text: "Orders",
        to: {
          name: "auth.orders.listing"
        },
        disabled: false,
        exact: true
      }]
    };
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=template&id=5792b445":
/*!**********************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=template&id=5792b445 ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************/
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
  }, [_c("v-breadcrumbs", {
    attrs: {
      items: _vm.bread
    },
    scopedSlots: _vm._u([{
      key: "divider",
      fn: function fn() {
        return [_c("v-icon", [_vm._v("mdi-forward")])];
      },
      proxy: true
    }])
  }), _vm._v(" "), _c("v-row", {
    attrs: {
      "no-gutters": ""
    }
  }, [_c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("div", {
    staticClass: "text-center"
  }, [_c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "pink",
      label: "",
      "text-color": "white"
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v("mdi-cash")]), _vm._v(_vm._s(_vm.orderData.total_amount) + "\n                ")], 1), _vm._v(" "), _vm.order.currency ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "primary",
      label: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v("mdi-currency-usd")]), _vm._v(_vm._s(_vm.order.currency.toUpperCase()) + "\n                ")], 1) : _vm._e(), _vm._v(" "), _vm.order.currency ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "secondary",
      label: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v("mdi-calendar")]), _vm._v(_vm._s(_vm.order.created_at_formatted) + "\n                ")], 1) : _vm._e(), _vm._v(" "), _c("v-btn", {
    on: {
      click: _vm.downloadPDF
    }
  }, [_vm._v("Download Order")])], 1)]), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-card", {
    staticClass: "mb-5 mx-auto ml-3 mr-3 pa-3",
    attrs: {
      loading: _vm.statusUpdating,
      disabled: _vm.statusUpdating,
      elevate: "2"
    }
  }, [_c("h4", [_vm._v("Update Order Status")]), _vm._v(" "), _c("v-select", {
    attrs: {
      items: _vm.orderStatuses,
      "item-text": "text",
      "item-value": "text",
      label: "Order Status"
    },
    model: {
      value: _vm.currentStatus,
      callback: function callback($$v) {
        _vm.currentStatus = $$v;
      },
      expression: "currentStatus"
    }
  }), _vm._v(" "), _c("v-btn", {
    on: {
      click: _vm.updateStatus
    }
  }, [_vm._v("Update")])], 1)], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "4"
    }
  }, [_c("v-card", {
    staticClass: "mb-5 mx-auto ml-3 mr-3 pa-3",
    attrs: {
      loading: _vm.statusUpdating,
      disabled: _vm.statusUpdating,
      elevate: "2"
    }
  }, [_c("h4", [_vm._v("Order Detail")]), _vm._v(" "), _c("p", [_vm._v("Order Number : " + _vm._s(_vm.orderData.order_number))]), _vm._v(" "), _c("p", [_vm._v("Toal Products : " + _vm._s(_vm.orderData.quantity))]), _vm._v(" "), _c("p", [_vm._v("Subtotal : $" + _vm._s(_vm.orderData.sub_total))]), _vm._v(" "), _c("p", [_vm._v("Coupon Discount : " + _vm._s(_vm.orderData.coupon_discount))]), _vm._v(" "), _c("p", [_vm._v("Shipping Cost : " + _vm._s(_vm.orderData.shipping))]), _vm._v(" "), _c("p", [_vm._v("Total Amount : $" + _vm._s(_vm.orderData.total_amount))]), _vm._v(" "), _c("p", [_vm._v("Order Date : " + _vm._s(_vm.orderData.created_at_formatted))]), _vm._v(" "), _c("p", [_vm._v("Payment Type : " + _vm._s(_vm.orderData.payment_method))]), _vm._v(" "), _c("p", [_vm._v("Payment Status : " + _vm._s(_vm.orderData.payment_status))])])], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "4"
    }
  }, [_c("v-card", {
    staticClass: "mb-5 mx-auto ml-3 mr-3 pa-3",
    attrs: {
      loading: _vm.statusUpdating,
      disabled: _vm.statusUpdating,
      elevate: "2"
    }
  }, [_c("h4", [_vm._v("Customer Detail")]), _vm._v(" "), _c("p", [_vm._v("Name : " + _vm._s(_vm.user.name))]), _vm._v(" "), _c("p", [_vm._v("Email : " + _vm._s(_vm.user.email))]), _vm._v(" "), _c("p", [_vm._v("Phone : " + _vm._s(_vm.user.phone))])])], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "4"
    }
  }, [_c("v-card", {
    staticClass: "mb-5 mx-auto ml-3 mr-3 pa-3",
    attrs: {
      loading: _vm.statusUpdating,
      disabled: _vm.statusUpdating,
      elevate: "2"
    }
  }, [_c("h4", [_vm._v("Shipping Detail")]), _vm._v(" "), _c("p", [_vm._v("Name : " + _vm._s(_vm.orderData.first_name) + " " + _vm._s(_vm.orderData.last_name))]), _vm._v(" "), _c("p", [_vm._v("Email : " + _vm._s(_vm.orderData.email))]), _vm._v(" "), _c("p", [_vm._v("Address : " + _vm._s(_vm.orderData.address1))]), _vm._v(" "), _c("p", [_vm._v(" " + _vm._s(_vm.orderData.city) + ", " + _vm._s(_vm.orderData.state))]), _vm._v(" "), _c("p", [_vm._v("Phone : " + _vm._s(_vm.orderData.phone))])])], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-card", {
    staticClass: "mb-5 mx-auto ml-3 mr-3 pa-3",
    attrs: {
      loading: _vm.statusUpdating,
      disabled: _vm.statusUpdating,
      elevate: "2"
    }
  }, [_c("h4", [_vm._v("Order Products")]), _vm._v(" "), _c("v-simple-table", {
    scopedSlots: _vm._u([{
      key: "default",
      fn: function fn() {
        return [_c("thead", [_c("tr", [_c("th", {
          staticClass: "text-left"
        }, [_vm._v("Image")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Name")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Custom")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Variant")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Price")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Quantity")]), _vm._v(" "), _c("th", {
          staticClass: "text-left"
        }, [_vm._v("Total")])])]), _vm._v(" "), _c("tbody", _vm._l(_vm.orderData.products, function (item, index) {
          return _c("tr", {
            key: index
          }, [_c("td", [item.product_detail ? _c("span", [_c("v-img", {
            attrs: {
              "lazy-src": item.image_url,
              "max-height": "150",
              "max-width": "150",
              src: item.image
            }
          })], 1) : _vm._e()]), _vm._v(" "), _c("td", [_vm._v(_vm._s(item.product_name))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(item.is_custom == 0 ? "No" : "Yes"))]), _vm._v(" "), _c("td", [item.is_variant == 1 ? _c("span", _vm._l(JSON.parse(item.variant), function (value, key) {
            return _c("span", [_c("div", [_vm._v(_vm._s(key) + ": " + _vm._s(value))])]);
          }), 0) : _c("span")]), _vm._v(" "), _c("td", [_vm._v("$" + _vm._s(item.price))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(item.quantity))]), _vm._v(" "), _c("td", [_vm._v("$" + _vm._s(item.total))])]);
        }), 0)];
      },
      proxy: true
    }])
  })], 1)], 1), _vm._v(" "), _vm._l(_vm.applicants, function (applicant, applicantk) {
    return _c("v-col", {
      key: applicantk,
      attrs: {
        cols: "6",
        sm: "6"
      }
    }, [_c("v-card", {
      staticClass: "mx-auto ml-3"
    }, [_c("v-list-item", {
      attrs: {
        "two-line": ""
      }
    }, [_c("v-list-item-content", [_c("v-list-item-title", {
      staticClass: "text-h5"
    }, [_vm._v("Applicant " + _vm._s(applicantk + 1))])], 1)], 1), _vm._v(" "), _c("v-card-text", [_c("v-row", {
      attrs: {
        align: "center"
      }
    }, [_c("v-col", {
      staticClass: "text-h5",
      attrs: {
        cols: "6"
      }
    }, [_vm._v("\n                            " + _vm._s(applicant.first_name) + " " + _vm._s(applicant.last_name) + "\n                        ")]), _vm._v(" "), _c("v-col", {
      attrs: {
        cols: "6"
      }
    }, [_c("v-img", {
      attrs: {
        src: applicant.photograph,
        alt: "Sunny image",
        width: "92"
      }
    })], 1)], 1)], 1), _vm._v(" "), _c("v-simple-table", {
      scopedSlots: _vm._u([{
        key: "default",
        fn: function fn() {
          return [_c("tbody", [_c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-phone")]), _vm._v("Phone")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.phone))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-email")]), _vm._v("Email")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.email))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-flag")]), _vm._v("Country")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(_vm.order.country.country_name))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-passport")]), _vm._v("Passport #")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.passport_no))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-calendar")]), _vm._v("Travel Date")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.travel_date))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-briefcase")]), _vm._v("Profession")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.profession))])]), _vm._v(" "), _c("tr", [_c("td", [_c("v-icon", [_vm._v("mdi-airport")]), _vm._v("Purpose")], 1), _vm._v(" "), _c("td", [_vm._v(_vm._s(applicant.purpose))])])])];
        },
        proxy: true
      }], null, true)
    }), _vm._v(" "), _c("v-card-actions", [_c("v-btn", {
      attrs: {
        small: "",
        text: ""
      },
      on: {
        click: function click($event) {
          return _vm.downloadFile(applicant.passport);
        }
      }
    }, [_vm._v("\n                        Download Passport\n                    ")]), _vm._v(" "), _c("v-btn", {
      attrs: {
        small: "",
        text: ""
      },
      on: {
        click: function click($event) {
          return _vm.downloadFile(applicant.photograph);
        }
      }
    }, [_vm._v("\n                        Download Photograph\n                    ")]), _vm._v(" "), _c("v-btn", {
      attrs: {
        small: "",
        text: ""
      },
      on: {
        click: function click($event) {
          return _vm.downloadFile(applicant.nationalId);
        }
      }
    }, [_vm._v("\n                        Download National ID\n                    ")])], 1)], 1)], 1);
  })], 2)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./resources/js/services/auth/default.js":
/*!***********************************************!*\
  !*** ./resources/js/services/auth/default.js ***!
  \***********************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var axios = __webpack_require__(/*! axios */ "./node_modules/axios/index.js");
var defaultservice = /*#__PURE__*/function () {
  function defaultservice(baseuri) {
    _classCallCheck(this, defaultservice);
    // Constructor
    this.baseuri = baseuri;
  }
  return _createClass(defaultservice, [{
    key: "getlist",
    value: function getlist(params) {
      return axios.get("/api/".concat(this.baseuri).concat(params !== null && params !== void 0 ? params : '')).then(function (response) {
        return response.data;
      })["catch"](function (error) {
        return error;
      });
    }
  }, {
    key: "create",
    value: function () {
      var _create = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee(formData) {
        var res;
        return _regenerator().w(function (_context) {
          while (1) switch (_context.n) {
            case 0:
              _context.n = 1;
              return axios.post('/api/' + this.baseuri, formData).then(function (e) {
                return {
                  status: 1,
                  data: e.data.data
                };
              })["catch"](function (e) {
                return {
                  status: 0,
                  data: e.response.data.errors
                };
              });
            case 1:
              res = _context.v;
              return _context.a(2, res);
          }
        }, _callee, this);
      }));
      function create(_x) {
        return _create.apply(this, arguments);
      }
      return create;
    }()
  }, {
    key: "delete",
    value: function _delete(_ref) {
      var query = _ref.query,
        id = _ref.id;
      return axios["delete"]("/api/".concat(this.baseuri, "/").concat(id));
    }
  }, {
    key: "get",
    value: function get(id) {
      return axios.get("/api/".concat(this.baseuri, "/").concat(id)).then(function (e) {
        return e.data.data;
      });
    }
  }, {
    key: "getProductData",
    value: function getProductData(brand_id, item_type_id) {
      return axios.get("/api/".concat(this.baseuri, "/").concat(brand_id, "/").concat(item_type_id)).then(function (response) {
        return response.data;
      })["catch"](function (error) {
        return error;
      });
    }
  }, {
    key: "update",
    value: function () {
      var _update = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2(formData, id) {
        var res;
        return _regenerator().w(function (_context2) {
          while (1) switch (_context2.n) {
            case 0:
              formData.append('_method', 'put');
              _context2.n = 1;
              return axios.post('/api/' + this.baseuri + '/' + id, formData).then(function (e) {
                return {
                  status: 1,
                  data: e.data.data
                };
              })["catch"](function (e) {
                return {
                  status: 0,
                  data: e.response.data.errors
                };
              });
            case 1:
              res = _context2.v;
              return _context2.a(2, res);
          }
        }, _callee2, this);
      }));
      function update(_x2, _x3) {
        return _update.apply(this, arguments);
      }
      return update;
    }()
  }, {
    key: "getQrcode",
    value: function () {
      var _getQrcode = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3(params) {
        return _regenerator().w(function (_context3) {
          while (1) switch (_context3.n) {
            case 0:
              _context3.n = 1;
              return axios({
                url: '/api/' + this.baseuri,
                method: 'GET',
                responseType: 'text/plain'
              }).then(function (response) {
                return response.data;
              });
            case 1:
              return _context3.a(2, _context3.v);
          }
        }, _callee3, this);
      }));
      function getQrcode(_x4) {
        return _getQrcode.apply(this, arguments);
      }
      return getQrcode;
    }()
  }]);
}();
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (defaultservice);

/***/ }),

/***/ "./resources/js/views/Order/View.vue":
/*!*******************************************!*\
  !*** ./resources/js/views/Order/View.vue ***!
  \*******************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./View.vue?vue&type=template&id=5792b445 */ "./resources/js/views/Order/View.vue?vue&type=template&id=5792b445");
/* harmony import */ var _View_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./View.vue?vue&type=script&lang=js */ "./resources/js/views/Order/View.vue?vue&type=script&lang=js");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! !../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */
;
var component = (0,_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _View_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_1__["default"],
  _View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__.render,
  _View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns,
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/Order/View.vue"
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (component.exports);

/***/ }),

/***/ "./resources/js/views/Order/View.vue?vue&type=script&lang=js":
/*!*******************************************************************!*\
  !*** ./resources/js/views/Order/View.vue?vue&type=script&lang=js ***!
  \*******************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_View_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./View.vue?vue&type=script&lang=js */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=script&lang=js");
 /* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_index_js_vue_loader_options_View_vue_vue_type_script_lang_js__WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/Order/View.vue?vue&type=template&id=5792b445":
/*!*************************************************************************!*\
  !*** ./resources/js/views/Order/View.vue?vue&type=template&id=5792b445 ***!
  \*************************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "render": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__.render),
/* harmony export */   "staticRenderFns": () => (/* reexport safe */ _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__.staticRenderFns)
/* harmony export */ });
/* harmony import */ var _node_modules_babel_loader_lib_index_js_clonedRuleSet_5_use_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ruleSet_1_rules_2_node_modules_vue_loader_lib_index_js_vue_loader_options_View_vue_vue_type_template_id_5792b445__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!../../../../node_modules/vue-loader/lib/index.js??vue-loader-options!./View.vue?vue&type=template&id=5792b445 */ "./node_modules/babel-loader/lib/index.js??clonedRuleSet-5.use[0]!./node_modules/vue-loader/lib/loaders/templateLoader.js??ruleSet[1].rules[2]!./node_modules/vue-loader/lib/index.js??vue-loader-options!./resources/js/views/Order/View.vue?vue&type=template&id=5792b445");


/***/ })

}]);