const Auth = {
    // Check if user is logged in. If not, redirect to login page.
    checkAuth: function () {
        const isLoggedIn = localStorage.getItem('isLoggedIn');
        if (!isLoggedIn) {
            // Save current page to redirect back after login
            const currentPage = window.location.pathname.split('/').pop();
            window.location.href = `login.html?redirect=${currentPage}`;
        }
    },

    // Handle login
    login: function (event) {
        event.preventDefault();

        // Simulate successful login
        localStorage.setItem('isLoggedIn', 'true');

        // Always redirect to home page as per user request
        window.location.href = 'index.html';
    },

    // Handle logout
    logout: function () {
        localStorage.removeItem('isLoggedIn');
        window.location.href = 'login.html';
    }
};
