import { BrowserRouter as Router, Routes, Route, useParams } from "react-router-dom";
import { AuthProvider } from "./context/AuthContext";
import { ToastProvider } from "./context/ToastContext";
import { GROUPS } from "./utils/format";
import RequireAuth from "./components/RequireAuth";
import Home from "./pages/Home";
import Listing from "./pages/Listing";
import AnnouncementDetail from "./pages/AnnouncementDetail";
import CreateAnnouncement from "./pages/CreateAnnouncement";
import EditAnnouncement from "./pages/EditAnnouncement";
import MyAnnouncements from "./pages/MyAnnouncements";
import NotFound from "./pages/NotFound";
import Validation from "./pages/admin/Validation";
import ManageAnnouncements from "./pages/admin/ManageAnnouncements";
import Users from "./pages/admin/Users";
import Cities from "./pages/admin/Cities";
import Categories from "./pages/admin/Categories";
import AdminForm from "./pages/admin/AdminForm";

/** /announcements/:slug is either a category page or an ad id, like the Blade version. */
const AnnouncementOrGroup = () => {
    const { slug } = useParams();
    if (/^\d+$/.test(slug)) return <AnnouncementDetail />;
    if (GROUPS.some((g) => g.slug === slug)) return <Listing key={slug} group={slug} />;
    return <NotFound />;
};

const member = (element) => <RequireAuth>{element}</RequireAuth>;
const admin = (element) => <RequireAuth admin>{element}</RequireAuth>;

function App() {
    return (
        <Router>
            <AuthProvider>
                <ToastProvider>
                    <Routes>
                        <Route path="/" element={<Home />} />
                        <Route path="/announcements" element={<Listing />} />
                        <Route path="/announcements/create" element={member(<CreateAnnouncement />)} />
                        <Route path="/announcements/myannouncement" element={member(<MyAnnouncements />)} />
                        <Route path="/announcements/delete" element={admin(<ManageAnnouncements />)} />
                        <Route path="/announcements/:id/edit" element={member(<EditAnnouncement />)} />
                        <Route path="/announcements/:slug" element={<AnnouncementOrGroup />} />
                        <Route path="/announcement/validate" element={admin(<Validation />)} />
                        <Route path="/users" element={admin(<Users />)} />
                        <Route path="/city" element={admin(<Cities />)} />
                        <Route path="/city/create" element={admin(<AdminForm type="city" />)} />
                        <Route path="/city/:id/edit" element={admin(<AdminForm type="city" />)} />
                        <Route path="/category" element={admin(<Categories />)} />
                        <Route path="/category/create" element={admin(<AdminForm type="category" />)} />
                        <Route path="/category/:id/edit" element={admin(<AdminForm key="edit" type="category" />)} />
                        <Route path="/forbidden" element={<NotFound code={403} />} />
                        <Route path="*" element={<NotFound />} />
                    </Routes>
                </ToastProvider>
            </AuthProvider>
        </Router>
    );
}

export default App;
