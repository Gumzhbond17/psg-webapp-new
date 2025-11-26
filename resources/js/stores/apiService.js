import axios from "axios";
import { useAuthStore } from "../stores/auth.js";
import { useToastr } from "../toastr.js";

export function createApiService() {
    const authStore = useAuthStore();
    const toastr = useToastr();

    const formatItem = (key) => {
        return key
            .replace(/_/g, " ")
            .replace(/-/g, " ")
            .replace(/([a-z])([A-Z])/g, "$1 $2")
            .replace(/\b\w/g, (char) => char.toUpperCase())
            .replace(/ /g, "")
            .replace(/\b\w/g, (char) => char.toLowerCase());
    };

    const formatHeader = (key) => {
        return key
            .replace(/_/g, " ") // Replace underscores with spaces
            .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
            .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
    };

    const clearForm = (form) =>
        Object.keys(this[form]).forEach((key) => (this[form][key] = null));

    const fillForm = (form, data) => {
        Object.keys(this[form]).forEach((key) => {
            this[form][key] = data[key];
        });
    };

    const downloadFile = (fileName) => {
        const url = `/api/downloads/download_file/${fileName}`;
        window.location.href = url;
    };

    const viewFile = (filePath) => {
        const validTypes = ["jpg", "jpeg", "png", "txt", "pdf"];
        if (validTypes.includes(filePath.split(".").pop().toLowerCase())) {
            window.open(
                `${window.location.origin}/assets/images/${filePath}`,
                "_blank"
            );
        } else {
            toastr.info("File isn't viewable; please download instead.");
        }
    };

    async function fetchAuthCRUD(submenu) {
        if (!authStore || !authStore.getToken) {
            console.error("Auth Store or Token not available for API call.");
            throw new Error("Authentication dependency missing.");
        }

        try {
            const response = await axios.get(
                `api/auth/auth-action?submenu=${submenu}`,
                {
                    headers: {
                        Authorization: `Bearer ${authStore.getToken}`,
                    },
                }
            );
            return response.data[0];
        } catch (error) {
            console.error(`Error fetching table '${submenu}':`, error);
            throw error;
        }
    }

    async function fetchAuthAccess() {
        if (!authStore || !authStore.getToken) {
            console.error("Auth Store or Token not available for API call.");
            throw new Error("Authentication dependency missing.");
        }

        try {
            const response = await axios.get("/api/auth/auth-access", {
                headers: {
                    Authorization: `Bearer ${authStore.getToken}`,
                },
            });

            return response.data[0];
        } catch (error) {
            console.error("Error fetching table:", error);
            throw error;
        }
    }

    async function fetchTable(tableName) {
        if (!authStore || !authStore.getToken) {
            console.error("Auth Store or Token not available for API call.");
            throw new Error("Authentication dependency missing.");
        }

        try {
            const response = await axios.get(
                `/api/global/fetch-table?table=${tableName}`,
                {
                    headers: {
                        Authorization: `Bearer ${authStore.getToken}`,
                    },
                }
            );
            
            return response.data;
        } catch (error) {
            console.error(`Error fetching table '${tableName}':`, error);
            throw error;
        }
    }

    async function fetchApi(apiString) {
        if (!authStore || !authStore.getToken) {
            console.error("Auth Store or Token not available for API call.");
            throw new Error("Authentication dependency missing.");
        }

        try {
            const response = await axios.get(`/api/${apiString}`, {
                headers: {
                    Authorization: `Bearer ${authStore.getToken}`,
                },
            });
            return response.data;
        } catch (error) {
            console.error(`Error fetching table '${apiString}':`, error);
            throw error;
        }
    }

    return {
        fetchTable,
        fetchApi,
        formatItem,
        formatHeader,
        clearForm,
        fillForm,
        downloadFile,
        viewFile,
        fetchAuthCRUD,
        fetchAuthAccess,
    };
}
