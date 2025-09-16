import { Link, Outlet } from 'react-router-dom';

const Dashboard = () => {
    return (
        <div>
            <nav>
                <Link to="/">Dashboard</Link>
                <Link to="/settings">Go to Settings</Link>
            </nav>
            <Outlet />
        </div>
    );
};

export default Dashboard;