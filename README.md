# Job Manager React + GraphQL

A modern WordPress plugin for managing job listings. This plugin features a React-based administration interface, a custom database table for storage, and a GraphQL API for frontend data fetching.

## 🚀 Features

- **React Admin UI:** Built using `@wordpress/components` for a native WordPress look and feel.
- **Full CRUD:** Add, Edit, and Delete jobs directly from the dashboard.
- **Custom Storage:** Data is stored in a custom `wp_custom_jobs` table for performance.
- **GraphQL API:** Extends WPGraphQL to expose jobs at the `/graphql` endpoint.
- **Frontend Search:** A React-powered frontend shortcode with live filtering.
- **Modular Architecture:** Clean PHP structure for easy maintenance.

## 📋 Prerequisites

This plugin requires the following to be installed and active:

1.  **WordPress 6.2+**
2.  **WPGraphQL Plugin** (Available on [WordPress.org](https://wordpress.org/plugins/wp-graphql/))
3.  **Node.js & NPM** (Only required for development/building)

## 🛠️ Installation

1.  Upload the `job-manager-plugin` folder to your `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  Ensure **WPGraphQL** is also activated.
4.  Navigate to **Settings > Permalinks** and click "Save Changes" to flush the REST API routes.

## 💻 Development & Building

If you wish to modify the React code, follow these steps:

1.  Navigate to the plugin directory:
    ```bash
    cd wp-content/plugins/job-manager-plugin
    ```
2.  Install dependencies:
    ```bash
    npm install
    ```
3.  Start the development watcher:
    ```bash
    npm run start
    ```
4.  Build for production:
    ```bash
    npm run build
    ```

## 📖 Usage

### Admin Management

Go to the **Job Manager** menu in your WordPress sidebar to add, edit, or delete job listings.

### Frontend Display

To display the job board with the live search filter on any page or post, use the following shortcode:

`[job_board_react]`

### GraphQL Query Example

You can query the jobs from any external application or the GraphiQL IDE:

```graphql
query GetJobs {
  allJobs {
    id
    title
    company
    description
  }
}
```
