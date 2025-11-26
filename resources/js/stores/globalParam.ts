import { defineStore } from "pinia";
import moment from "moment";


const LAST_AVAILABLE_DATE_DATA = moment().subtract(1, "days").toDate();
const TODAY_DATE = moment().toDate();
const DATE_FORMAT = "YYYY-MM-DD";

export const useGlobalParamStore = defineStore("globalParam", {
    state: () => ({
        // hardcode selectedDate to the latest available data
        selectedDate: new Date(LAST_AVAILABLE_DATE_DATA),
        lastAvailableDateData: new Date(LAST_AVAILABLE_DATE_DATA),
        lastUpdatedDate: new Date(),
        todayDate: new Date(TODAY_DATE),
        lastAvailableDate: new Date(TODAY_DATE),
        // authAccess: {}
    }),
    getters: {
        getSelectedDate: (state) =>
            moment(state.selectedDate).format(DATE_FORMAT),

        getLastAvailableDateData: (state) => state.lastAvailableDateData,

        // Return date format example: Nov 13, 2024, at 15:32
        getLastUpdatedDate: (state) =>
            moment(state.lastUpdatedDate).format(DATE_FORMAT),

        getTodayDate: (state) => moment(state.todayDate).format(DATE_FORMAT),
        getLastAvailableDate: (state) => state.lastAvailableDate,

        // getAuthAccess: (state) => state.authAccess,
    },
    actions: {
        setSelectedDate(selectedDate: Date) {
            this.selectedDate = new Date(selectedDate);
        },
        setLastUpdatedDate(lastUpdatedDate: Date) {
            this.lastUpdatedDate = new Date(lastUpdatedDate);
        },
        setTodayDate(todayDate: Date) {
            this.todayDate = new Date(todayDate);
        },

        // setAuthAccess(authAccess: any) {
        //     this.authAccess = authAccess;
        // },
    },
});
