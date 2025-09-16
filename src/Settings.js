import { Link } from 'react-router-dom';

const Settings = () => {
    return (
        <div>
            <h1>Settings Page</h1>
            <p>Manage your plugin settings here.</p>
            <Link to="/">Go back to Dashboard</Link>
        </div>
    );
};

export default Settings;