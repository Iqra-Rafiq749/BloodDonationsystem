(function () {
  const DEFAULT_API_BASE = "/api";

  function getApiBase() {
    const custom = window.API_BASE_URL || localStorage.getItem("bdms_api_base");
    return (custom ? custom.replace(/\/+$/, "") : DEFAULT_API_BASE);
  }

  function getToken() {
    return localStorage.getItem("bdms_admin_token") || "";
  }

  function setToken(token) {
    if (token) {
      localStorage.setItem("bdms_admin_token", token);
    } else {
      localStorage.removeItem("bdms_admin_token");
    }
  }

  function esc(val) {
    return String(val ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  async function apiRequest(endpoint, options = {}) {
    const headers = Object.assign({ "Content-Type": "application/json" }, options.headers || {});
    const token = getToken();
    if (token) {
      headers["Authorization"] = "Bearer " + token;
    }

    const res = await fetch(getApiBase() + endpoint, Object.assign({}, options, { headers }));
    let data = {};
    try {
      data = await res.json();
    } catch (_) {
      data = {};
    }

    if (!res.ok) {
      const msg = data.error || ("Request failed with status " + res.status);
      const err = new Error(msg);
      err.status = res.status;
      err.data = data;
      throw err;
    }
    return data;
  }

  function showAlert(el, message, type = "success") {
    if (!el) return;
    el.className = "alert" + (type === "error" ? " error" : type === "info" ? " info" : "");
    el.textContent = message;
    el.classList.remove("hidden");
  }

  function badgeClass(value) {
    return "badge badge-" + String(value || "").toLowerCase();
  }

  async function updateFooterStatus() {
    const el = document.getElementById("api-status-text");
    if (!el) return;
    try {
      const h = await apiRequest("/health.php");
      const dbLabel = (h.database && typeof h.database === "object")
        ? (h.database.driver + (h.database.connected ? " connected" : " disconnected"))
        : (h.database || "connected");
      el.textContent = "Backend API: Online (" + dbLabel + ")";
    } catch (_) {
      el.textContent = "Backend API: Not reachable (check EC2 / vercel.json)";
    }
  }

  document.addEventListener("DOMContentLoaded", updateFooterStatus);

  window.BDMS = {
    apiRequest,
    esc,
    showAlert,
    badgeClass,
    getToken,
    setToken,
    getApiBase
  };
})();
