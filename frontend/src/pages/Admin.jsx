import React, { useCallback, useEffect, useState } from "react";
import { Navigate, Link } from "react-router-dom";
import { Button } from "../components/ui/button";
import { Input } from "../components/ui/input";
import { Loader2, Package, ShoppingBag, Users, KeyRound, Mail, RefreshCw, Trash2, ShieldAlert } from "lucide-react";
import { useAuth } from "../context/AuthContext";
import api from "../lib/api";
import { useToast } from "../hooks/use-toast";

const TABS = [
  { id: "products", label: "Products", Icon: Package },
  { id: "orders", label: "Orders", Icon: ShoppingBag },
  { id: "leads", label: "Leads", Icon: Users },
  { id: "keys", label: "Key Inventory", Icon: KeyRound },
  { id: "emails", label: "Emails", Icon: Mail },
];

const Th = ({ children }) => <th className="text-left text-[11px] uppercase tracking-wide text-slate-400 font-semibold px-3 py-2 whitespace-nowrap">{children}</th>;
const Td = ({ children, className = "" }) => <td className={`px-3 py-2.5 text-sm text-slate-700 align-middle ${className}`}>{children}</td>;

/* ---------------- Products tab ---------------- */
const ProductsTab = ({ toast }) => {
  const [rows, setRows] = useState(null);
  const [edits, setEdits] = useState({});
  const load = useCallback(() => api.get("/api/admin/products").then(({ data }) => setRows(data)), []);
  useEffect(() => { load(); }, [load]);

  const save = async (p) => {
    const e = edits[p.id] || {};
    try {
      await api.patch(`/api/admin/products/${p.id}`, {
        price: e.price !== undefined ? parseFloat(e.price) : undefined,
        originalPrice: e.originalPrice !== undefined ? parseFloat(e.originalPrice) : undefined,
        badge: e.badge,
        inStock: e.inStock,
      });
      toast({ title: "Product updated", description: p.name });
      setEdits((s) => { const c = { ...s }; delete c[p.id]; return c; });
      load();
    } catch (err) {
      toast({ title: "Update failed", description: err.response?.data?.detail || err.message });
    }
  };
  const setEdit = (id, k, v) => setEdits((s) => ({ ...s, [id]: { ...s[id], [k]: v } }));

  if (!rows) return <div className="py-10 text-center"><Loader2 className="w-5 h-5 animate-spin mx-auto text-blue-600" /></div>;
  return (
    <div className="overflow-x-auto bg-white rounded-xl border border-slate-200">
      <table className="w-full" data-testid="admin-products-table">
        <thead className="border-b border-slate-100"><tr><Th>Product</Th><Th>Price</Th><Th>Was</Th><Th>Badge</Th><Th>In Stock</Th><Th /></tr></thead>
        <tbody className="divide-y divide-slate-50">
          {rows.map((p) => {
            const e = edits[p.id] || {};
            const dirty = Object.keys(e).length > 0;
            return (
              <tr key={p.id}>
                <Td className="max-w-[320px]"><div className="flex items-center gap-2"><img src={p.image} alt="" className="w-8 h-8 object-contain rounded bg-slate-50" /><span className="text-xs font-medium line-clamp-2">{p.name}</span></div></Td>
                <Td><Input className="w-24 h-8 text-sm" value={e.price ?? p.price} onChange={(ev) => setEdit(p.id, "price", ev.target.value)} data-testid={`admin-price-${p.id}`} /></Td>
                <Td><Input className="w-24 h-8 text-sm" value={e.originalPrice ?? (p.originalPrice || "")} onChange={(ev) => setEdit(p.id, "originalPrice", ev.target.value)} /></Td>
                <Td><Input className="w-28 h-8 text-sm" value={e.badge ?? (p.badge || "")} placeholder="—" onChange={(ev) => setEdit(p.id, "badge", ev.target.value)} /></Td>
                <Td>
                  <button onClick={() => setEdit(p.id, "inStock", !(e.inStock ?? p.inStock !== false))}
                    className={`text-xs font-semibold px-2.5 py-1 rounded-full ${(e.inStock ?? p.inStock !== false) ? "bg-emerald-100 text-emerald-700" : "bg-red-100 text-red-600"}`}
                    data-testid={`admin-stock-${p.id}`}>
                    {(e.inStock ?? p.inStock !== false) ? "In Stock" : "Out of Stock"}
                  </button>
                </Td>
                <Td>{dirty && <Button size="sm" className="h-8 bg-blue-600 hover:bg-blue-700" onClick={() => save(p)} data-testid={`admin-save-${p.id}`}>Save</Button>}</Td>
              </tr>
            );
          })}
        </tbody>
      </table>
    </div>
  );
};

/* ---------------- Orders tab ---------------- */
const STATUSES = ["pending_payment", "paid", "delivered", "refunded", "cancelled"];
const STATUS_COLORS = { paid: "bg-emerald-100 text-emerald-700", pending_payment: "bg-amber-100 text-amber-700", delivered: "bg-blue-100 text-blue-700", refunded: "bg-purple-100 text-purple-700", cancelled: "bg-slate-100 text-slate-500" };

const OrdersTab = ({ toast }) => {
  const [rows, setRows] = useState(null);
  const load = useCallback(() => api.get("/api/admin/orders").then(({ data }) => setRows(data)), []);
  useEffect(() => { load(); }, [load]);

  const setStatus = async (o, status) => {
    try { await api.patch(`/api/admin/orders/${o.order_id}`, { status }); toast({ title: `Order #${o.order_number} → ${status}` }); load(); }
    catch (err) { toast({ title: "Failed", description: err.response?.data?.detail || err.message }); }
  };
  const resend = async (o) => {
    try { await api.post(`/api/admin/orders/${o.order_id}/resend-email`); toast({ title: "Email queued/sent", description: `Order #${o.order_number}` }); }
    catch (err) { toast({ title: "Failed", description: err.response?.data?.detail || err.message }); }
  };

  if (!rows) return <div className="py-10 text-center"><Loader2 className="w-5 h-5 animate-spin mx-auto text-blue-600" /></div>;
  if (rows.length === 0) return <p className="text-sm text-slate-500 py-8 text-center">No orders yet.</p>;
  return (
    <div className="overflow-x-auto bg-white rounded-xl border border-slate-200">
      <table className="w-full" data-testid="admin-orders-table">
        <thead className="border-b border-slate-100"><tr><Th>Order</Th><Th>Customer</Th><Th>Items</Th><Th>Total</Th><Th>Status</Th><Th>Email</Th></tr></thead>
        <tbody className="divide-y divide-slate-50">
          {rows.map((o) => (
            <tr key={o.order_id}>
              <Td><div className="font-bold text-xs">#{o.order_number}</div><div className="text-[11px] text-slate-400">{new Date(o.created_at).toLocaleString()}</div></Td>
              <Td><div className="text-xs">{o.customer?.first_name} {o.customer?.last_name}</div><div className="text-[11px] text-slate-400">{o.email}</div></Td>
              <Td className="max-w-[260px]"><div className="text-[11px] text-slate-500 line-clamp-2">{o.items.map((i) => `${i.qty}× ${i.name}`).join(", ")}</div></Td>
              <Td><span className="font-bold text-xs">${Number(o.total).toFixed(2)}</span></Td>
              <Td>
                <select value={o.status} onChange={(e) => setStatus(o, e.target.value)}
                  className={`text-xs font-semibold rounded-full px-2 py-1 border-0 ${STATUS_COLORS[o.status] || "bg-slate-100"}`} data-testid={`admin-order-status-${o.order_number}`}>
                  {STATUSES.map((s) => <option key={s} value={s}>{s}</option>)}
                </select>
              </Td>
              <Td><Button size="sm" variant="outline" className="h-7 text-[11px]" onClick={() => resend(o)} data-testid={`admin-resend-${o.order_number}`}><RefreshCw className="w-3 h-3 mr-1" />Resend</Button></Td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
};

/* ---------------- Leads tab ---------------- */
const LeadsTab = () => {
  const [rows, setRows] = useState(null);
  useEffect(() => { api.get("/api/admin/leads").then(({ data }) => setRows(data)); }, []);
  if (!rows) return <div className="py-10 text-center"><Loader2 className="w-5 h-5 animate-spin mx-auto text-blue-600" /></div>;
  if (rows.length === 0) return <p className="text-sm text-slate-500 py-8 text-center">No leads captured yet.</p>;
  return (
    <div className="overflow-x-auto bg-white rounded-xl border border-slate-200">
      <table className="w-full" data-testid="admin-leads-table">
        <thead className="border-b border-slate-100"><tr><Th>Name</Th><Th>Email</Th><Th>Phone</Th><Th>Callback?</Th><Th>When</Th></tr></thead>
        <tbody className="divide-y divide-slate-50">
          {rows.map((l, i) => (
            <tr key={l.session_id || i}>
              <Td className="text-xs font-semibold">{l.name || "—"}</Td>
              <Td className="text-xs">{l.email || "—"}</Td>
              <Td className="text-xs">{l.phone || "—"}</Td>
              <Td>{l.callback_requested ? <span className="text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full">📞 Callback</span> : <span className="text-xs text-slate-400">No</span>}</Td>
              <Td className="text-[11px] text-slate-400">{l.ts ? new Date(l.ts).toLocaleString() : "—"}</Td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
};

/* ---------------- Keys tab ---------------- */
const KeysTab = ({ toast }) => {
  const [products, setProducts] = useState([]);
  const [data, setData] = useState(null);
  const [productId, setProductId] = useState("");
  const [keysText, setKeysText] = useState("");

  const load = useCallback(() => api.get("/api/admin/keys").then(({ data }) => setData(data)), []);
  useEffect(() => { api.get("/api/admin/products").then(({ data }) => setProducts(data)); load(); }, [load]);

  const addKeys = async () => {
    if (!productId || !keysText.trim()) return;
    try {
      const { data: res } = await api.post("/api/admin/keys", { product_id: productId, keys: keysText.split("\n") });
      toast({ title: `${res.added} key(s) added` });
      setKeysText("");
      load();
    } catch (err) { toast({ title: "Failed", description: err.response?.data?.detail || err.message }); }
  };
  const del = async (keyId) => {
    try { await api.delete(`/api/admin/keys/${keyId}`); load(); }
    catch (err) { toast({ title: "Failed", description: err.response?.data?.detail || err.message }); }
  };

  if (!data) return <div className="py-10 text-center"><Loader2 className="w-5 h-5 animate-spin mx-auto text-blue-600" /></div>;
  return (
    <div className="grid lg:grid-cols-2 gap-6">
      <div className="bg-white rounded-xl border border-slate-200 p-5">
        <h3 className="font-bold text-slate-900 text-sm mb-3">Add License Keys</h3>
        <select value={productId} onChange={(e) => setProductId(e.target.value)} className="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm" data-testid="admin-keys-product-select">
          <option value="">Select a product…</option>
          {products.map((p) => <option key={p.id} value={p.id}>{p.name}</option>)}
        </select>
        <textarea value={keysText} onChange={(e) => setKeysText(e.target.value)} rows={6} placeholder={"One key per line, e.g.\nXXXXX-XXXXX-XXXXX-XXXXX-XXXXX"}
          className="mt-3 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm font-mono" data-testid="admin-keys-textarea" />
        <Button onClick={addKeys} disabled={!productId || !keysText.trim()} className="mt-3 bg-blue-600 hover:bg-blue-700 w-full" data-testid="admin-keys-add-btn"><KeyRound className="w-4 h-4 mr-1.5" />Add Keys</Button>
      </div>
      <div className="bg-white rounded-xl border border-slate-200 p-5 overflow-y-auto max-h-[480px]">
        <h3 className="font-bold text-slate-900 text-sm mb-3">Inventory ({data.keys.filter((k) => k.status === "available").length} available / {data.keys.length} total)</h3>
        {data.keys.length === 0 && <p className="text-sm text-slate-400">No keys yet — add some on the left. Orders placed without available keys will say "key follows shortly" in the email.</p>}
        <div className="space-y-1.5" data-testid="admin-keys-list">
          {data.keys.map((k) => (
            <div key={k.key_id} className="flex items-center gap-2 text-xs border border-slate-100 rounded-lg px-2.5 py-1.5">
              <span className={`shrink-0 w-2 h-2 rounded-full ${k.status === "available" ? "bg-emerald-500" : "bg-slate-300"}`} />
              <span className="font-mono truncate">{k.key}</span>
              <span className="ml-auto text-[10px] text-slate-400 truncate max-w-[120px]">{products.find((p) => p.id === k.product_id)?.name?.slice(0, 24) || k.product_id}</span>
              {k.status === "available"
                ? <button onClick={() => del(k.key_id)} className="text-red-400 hover:text-red-600" aria-label="Delete key"><Trash2 className="w-3.5 h-3.5" /></button>
                : <span className="text-[10px] font-semibold text-slate-400">#{k.order_number}</span>}
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

/* ---------------- Emails tab ---------------- */
const EmailsTab = () => {
  const [rows, setRows] = useState(null);
  useEffect(() => { api.get("/api/admin/emails").then(({ data }) => setRows(data)); }, []);
  if (!rows) return <div className="py-10 text-center"><Loader2 className="w-5 h-5 animate-spin mx-auto text-blue-600" /></div>;
  if (rows.length === 0) return <p className="text-sm text-slate-500 py-8 text-center">No emails yet. Emails are queued here when no Resend API key is configured.</p>;
  return (
    <div className="overflow-x-auto bg-white rounded-xl border border-slate-200">
      <table className="w-full" data-testid="admin-emails-table">
        <thead className="border-b border-slate-100"><tr><Th>To</Th><Th>Subject</Th><Th>Status</Th><Th>When</Th></tr></thead>
        <tbody className="divide-y divide-slate-50">
          {rows.map((e, i) => (
            <tr key={i}>
              <Td className="text-xs">{e.to}</Td>
              <Td className="text-xs max-w-[300px] truncate">{e.subject}</Td>
              <Td><span className={`text-xs font-semibold px-2 py-0.5 rounded-full ${e.status === "sent" ? "bg-emerald-100 text-emerald-700" : e.status === "queued" ? "bg-amber-100 text-amber-700" : "bg-red-100 text-red-600"}`}>{e.status}</span></Td>
              <Td className="text-[11px] text-slate-400">{new Date(e.created_at).toLocaleString()}</Td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
};

/* ---------------- Page ---------------- */
export default function Admin() {
  const { user, logout } = useAuth();
  const { toast } = useToast();
  const [tab, setTab] = useState("products");
  const [stats, setStats] = useState(null);

  useEffect(() => {
    if (user && user.role === "admin") api.get("/api/admin/stats").then(({ data }) => setStats(data));
  }, [user, tab]);

  if (user === null) return <div className="min-h-screen flex items-center justify-center"><Loader2 className="w-6 h-6 animate-spin text-blue-600" /></div>;
  if (user === false) return <Navigate to="/login" replace />;
  if (user.role !== "admin") {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center px-4 text-center">
        <ShieldAlert className="w-12 h-12 text-amber-500" />
        <h1 className="text-xl font-bold text-slate-900 mt-3">Admin access required</h1>
        <p className="text-sm text-slate-500 mt-1">Your account doesn't have permission to view this page.</p>
        <Link to="/"><Button className="mt-5 bg-blue-600 hover:bg-blue-700 rounded-full px-6">Back to Store</Button></Link>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-slate-50" data-testid="admin-page">
      <header className="bg-slate-900 text-white">
        <div className="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between flex-wrap gap-3">
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-500 flex items-center justify-center font-extrabold">U</div>
            <div><div className="font-bold text-sm">UCODE SOFTTECH — Admin</div><div className="text-[11px] text-slate-400">{user.email}</div></div>
          </div>
          <div className="flex items-center gap-2">
            <Link to="/" className="text-xs text-slate-300 hover:text-white px-3 py-1.5">← Back to Store</Link>
            <Button size="sm" variant="outline" className="h-8 border-slate-600 bg-transparent text-slate-200 hover:bg-slate-800 hover:text-white" onClick={logout}>Sign Out</Button>
          </div>
        </div>
      </header>

      {stats && (
        <div className="max-w-7xl mx-auto px-4 pt-6 grid grid-cols-2 md:grid-cols-6 gap-3" data-testid="admin-stats">
          {[["Products", stats.products], ["Orders", stats.orders], ["Paid", stats.paid_orders], ["Leads", stats.leads], ["Keys Avail.", stats.keys_available], ["Emails Queued", stats.emails_queued]].map(([label, value]) => (
            <div key={label} className="bg-white rounded-xl border border-slate-200 p-3 text-center">
              <div className="text-xl font-extrabold text-slate-900">{value}</div>
              <div className="text-[11px] text-slate-500">{label}</div>
            </div>
          ))}
        </div>
      )}

      <div className="max-w-7xl mx-auto px-4 py-6">
        <div className="flex gap-1.5 mb-5 flex-wrap">
          {TABS.map((t) => (
            <button key={t.id} onClick={() => setTab(t.id)}
              className={`flex items-center gap-1.5 text-sm font-semibold px-4 py-2 rounded-full transition ${tab === t.id ? "bg-blue-600 text-white" : "bg-white border border-slate-200 text-slate-600 hover:border-blue-300"}`}
              data-testid={`admin-tab-${t.id}`}>
              <t.Icon className="w-4 h-4" />{t.label}
            </button>
          ))}
        </div>
        {tab === "products" && <ProductsTab toast={toast} />}
        {tab === "orders" && <OrdersTab toast={toast} />}
        {tab === "leads" && <LeadsTab />}
        {tab === "keys" && <KeysTab toast={toast} />}
        {tab === "emails" && <EmailsTab />}
      </div>
    </div>
  );
}
