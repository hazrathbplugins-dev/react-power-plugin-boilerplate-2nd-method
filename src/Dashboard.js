import { Link } from 'react-router-dom';

const Dashboard = () => {
    return (
        <div>
            <h1>Dashboard Page</h1>
            <p>Welcome to your plugin's dashboard! This is a React component.</p>
            <p>This is changes in dashboard again. but I use the babel preset</p>
            <Link to="/settings">Go to Settings</Link>
        </div>
    );
};

export default Dashboard;