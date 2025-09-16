import React from 'react';
import { createRoot } from '@wordpress/element';
import { HashRouter, Routes, Route } from 'react-router-dom';
import Dashboard from './Dashboard';
import Settings from './Settings';
import './index.scss';

const App = () => {
    return (
        <>
        <HashRouter>
            <Routes>
                <Route path="/" element={<Dashboard />} >
                    <Route index element={<p>Welcome</p>} />
                    <Route path="/settings" element={<Settings />} />
                </Route>
            </Routes>
        </HashRouter>
        </>
    );
};

const container = document.getElementById('my-react-plugin-dashboard');
if (container) {
    const root = createRoot(container);
    root.render(<App />);
}