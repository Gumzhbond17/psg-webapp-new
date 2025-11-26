import { defineStore } from "pinia";
import moment from 'moment';

const LAST_AVAILABLE_DATE_DATA = moment().subtract(0, 'days').toDate();
const DATE_FORMAT = 'YYYY-MM-DD';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: null,
    user: null,
    
    // hardcode selectedDate to the latest available data
    selectedDate: new Date(LAST_AVAILABLE_DATE_DATA),
    lastAvaliableDateData: new Date(LAST_AVAILABLE_DATE_DATA),
    // rowSelectData: null

  }),
  getters: {
    getToken: (state) => state.token,
    getUser: (state) => state.user,
    
    getSelectedDate: (state) => moment(state.selectedDate).format(DATE_FORMAT),
    getLastAvailableDateData: (state) => state.lastAvaliableDateData,
    // getRowSelectData: (state) => state.rowSelectData
  },
  actions: {
    setToken(newToken) {
      this.token = newToken
    },
    setUser(newUser) {
      this.user = newUser
    },
    setSelectedDate(selectedDate) {
      this.selectedDate = new Date(selectedDate);
    },
    removeToken() {
      this.token = null
    },
    removeUser() {
      this.user = null
    }
    // setRowSelectData(newRowSelectData) {
    //   this.rowSelectData = newRowSelectData
    // },
  }
})