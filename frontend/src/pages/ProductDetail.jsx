import React, { useState } from "react";
import { useParams, Link, useNavigate } from "react-router-dom";
import Header from "../components/Header";
import Footer from "../components/Footer";
import ProductCard from "../components/ProductCard";
import { appIcons } from "../mock";
import { catalog, findProduct, getVariantGroup } from "../data/variants";
import { COMPANY } from "../data/company";
import { useCurrency } from "../context/CurrencyContext";
import { useCart } from "../context/CartContext";
import { useToast } from "../hooks/use-toast";
import { Button } from "../components/ui/button";
import { Stars, MoreOptionsSection, ProductReviewsSection, CompareSection, ProductFaqSection } from "./ProductDetailSections";
import {
  Star, ShieldCheck, Zap, RotateCcw, Check, ShoppingCart,
  Monitor, Cpu, MemoryStick, HardDrive, Tv, Wifi, Phone, Mail, Minus, Plus, Flame, BadgeCheck, Laptop,
} from "lucide-react";

const APP_LABELS = { word: "Word", excel: "Excel", powerpoint: "PowerPoint", outlook: "Outlook", access: "Access", publisher: "Publisher" };

const soldLabel = (reviews) => {
  const n = Math.round((reviews || 100) * 1.5);
  return n >= 1000 ? `${(n / 1000).toFixed(1)}K+` : `${n}+`;
};

const optionClass = (active, available) => {
  const base = "text-sm font-medium px-4 py-2 rounded-lg border transition ";
  if (active) return base + "border-blue-600 bg-blue-50 text-blue-700 ring-1 ring-blue-600";
  if (available) return base + "border-slate-300 text-slate-700 hover:border-blue-400";
  return base + "border-slate-200 text-slate-400 opacity-50 blur-[0.6px] cursor-not-allowed";
};

const getCategoryLabel = (cur, isMac) => {
  if (cur.base === "windows") return "Windows OS";
  if (cur.base === "project" || cur.base === "visio") return "Microsoft Apps";
  return isMac ? "Office For Mac" : "Office For Windows";
};

const ProductDetail = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const product = findProduct(id) || catalog[0];
  const { addToCart } = useCart();
  const { format } = useCurrency();
  const { toast } = useToast();
  const [qty, setQty] = useState(1);

  React.useEffect(() => { window.scrollTo(0, 0); setQty(1); }, [id]);

  const { cur, versions, editions, osOptions, baseGroup } = getVariantGroup(product);
  const discount = product.originalPrice ? Math.round(((product.originalPrice - product.price) / product.originalPrice) * 100) : 0;
  const isMac = cur.os === "Mac";

  // Availability checks — unavailable options are shown blurred & disabled
  const editionAvailable = (ed) => baseGroup.some((p) => p.version === cur.version && p.os === cur.os && p.edition === ed);
  // OS is available if ANY product of this version exists on that OS (clicking jumps to the closest edition)
  const osAvailable = (os) => baseGroup.some((p) => p.version === cur.version && p.os === os);
  const versionAvailable = (v) => baseGroup.some((p) => p.version === v && p.os === cur.os);

  const optionClass = (active, available) =>
    `text-sm font-medium px-4 py-2 rounded-lg border transition ${
      active
        ? "border-blue-600 bg-blue-50 text-blue-700 ring-1 ring-blue-600"
        : available
        ? "border-slate-300 text-slate-700 hover:border-blue-400"
        : "border-slate-200 text-slate-400 opacity-50 blur-[0.6px] cursor-not-allowed"
    }`;

  const pickEdition = (ed) => {
    if (!editionAvailable(ed)) return;
    const t = baseGroup.find((p) => p.version === cur.version && p.os === cur.os && p.edition === ed);
    if (t && t.id !== product.id) navigate(`/product/${t.id}`);
  };
  const pickOS = (os) => {
    if (!osAvailable(os)) return;
    const t =
      baseGroup.find((p) => p.version === cur.version && p.os === os && p.edition === cur.edition) ||
      baseGroup.find((p) => p.version === cur.version && p.os === os);
    if (t && t.id !== product.id) navigate(`/product/${t.id}`);
  };
  const pickVersion = (v) => {
    if (!versionAvailable(v)) return;
    const t =
      baseGroup.find((p) => p.version === v && p.os === cur.os && p.edition === cur.edition) ||
      baseGroup.find((p) => p.version === v && p.os === cur.os) ||
      baseGroup.find((p) => p.version === v);
    if (t && t.id !== product.id) navigate(`/product/${t.id}`);
  };
  const versionLabel = (v) => (cur.base === "windows" ? `Windows ${v}` : v);

  const addAndToast = () => {
    addToCart(product, qty);
    toast({ title: "Added to cart", description: `${qty} × ${product.name}` });
  };

  // Related collections
  const samePlatform = catalog.filter((p) => p.platform === product.platform && p.id !== product.id);
  const moreOptions = samePlatform.filter((p) => p.name.toLowerCase().includes("office") || (p.apps && p.apps.length > 0)).slice(0, 6);
  const variantSiblings = baseGroup.filter((p) => p.id !== product.id);
  const compareItems = [
    ...variantSiblings,
    ...samePlatform.filter((p) => !variantSiblings.some((g) => g.id === p.id)),
  ].slice(0, 3);
  const youMayLike = catalog.filter((p) => p.id !== product.id).sort((a, b) => (b.reviews || 0) - (a.reviews || 0)).slice(0, 4);

  const categoryLabel = getCategoryLabel(cur, isMac);

  const sysReq = isMac
    ? [
        { icon: Monitor, k: "Operating System", v: "macOS 11 Big Sur or later" },
        { icon: Cpu, k: "Processor", v: "Intel or Apple Silicon (M1/M2/M3)" },
        { icon: MemoryStick, k: "RAM", v: "4 GB RAM" },
        { icon: HardDrive, k: "Storage", v: "10 GB available disk space" },
        { icon: Tv, k: "Display", v: "1280 x 800 screen resolution" },
        { icon: Wifi, k: "Internet", v: "Internet connectivity for activation" },
      ]
    : [
        { icon: Monitor, k: "Operating System", v: "Windows 10 or Windows 11" },
        { icon: Cpu, k: "Processor", v: "1.6 GHz or faster, 2-core processor" },
        { icon: MemoryStick, k: "RAM", v: "4 GB RAM (64-bit)" },
        { icon: HardDrive, k: "Storage", v: "4 GB available disk space" },
        { icon: Tv, k: "Display", v: "1280 x 768 screen resolution" },
        { icon: Wifi, k: "Internet", v: "Internet connectivity for activation" },
      ];

  const productFaqs = [
    { q: `Is ${product.name} a one-time purchase?`, a: "Yes. This is a one-time purchase with a lifetime license — there are no monthly or yearly subscription fees. You pay once and own the software permanently on your device." },
    { q: "How will I receive my product key?", a: "Your genuine product key is delivered to your email within 15-30 minutes of purchase, along with official download links and step-by-step activation instructions." },
    { q: "Is this a genuine product?", a: `Absolutely. ${COMPANY.brand} only sells 100% genuine licenses sourced from authorized distributors. Every key is verified before delivery and activates directly with the official vendor.` },
    { q: "What if I need help with installation?", a: `Our support team provides free installation and activation assistance. Call ${COMPANY.phone} or email ${COMPANY.email} — we're available ${COMPANY.hours}.` },
    { q: "What is your refund policy?", a: "We offer a 30-day money-back guarantee. If your license cannot be activated and our team can't resolve the issue, you'll receive a full refund — no questions asked." },
  ];

  const descBullets = [
    "One-time purchase — no monthly or yearly fees",
    "Lifetime license with free security updates",
    "Official product key delivered instantly by email",
    "Free customer support for installation and activation",
    `Compatible with ${isMac ? "macOS" : "Windows"} operating system`,
  ];

  return (
    <>
      <Header />
      <main className="bg-slate-50 min-h-screen" data-testid="product-detail-page">
        <div className="max-w-7xl mx-auto px-4 py-6">
          {/* Breadcrumb */}
          <div className="text-sm text-slate-500 mb-5" data-testid="breadcrumb">
            <Link to="/" className="hover:text-blue-700">Home</Link> / <Link to="/shop" className="hover:text-blue-700">Shop</Link> / <span className="text-slate-900">{product.name}</span>
          </div>

          {/* ============ MAIN PRODUCT AREA ============ */}
          <div className="grid lg:grid-cols-2 gap-8 lg:gap-12 bg-white rounded-2xl p-6 lg:p-10 border border-slate-200">
            {/* Image */}
            <div className="relative bg-gradient-to-br from-slate-50 to-blue-50/40 rounded-2xl p-8 flex items-center justify-center self-start">
              {discount > 0 && (
                <span className="absolute top-4 left-4 bg-rose-500 text-white text-xs font-bold px-2.5 py-1 rounded-md" data-testid="discount-badge">{discount}% Off</span>
              )}
              <img src={product.image} alt={product.name} className="max-h-[420px] object-contain" data-testid="product-image" />
            </div>

            {/* Info */}
            <div>
              <div className="flex items-center flex-wrap gap-2 mb-3" data-testid="product-badges">
                <span className="text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md">{product.platform}</span>
                {cur.year && <span className="text-xs font-semibold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">{cur.year}</span>}
                <span className="text-xs font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-md flex items-center gap-1"><Check className="w-3 h-3" />In Stock</span>
                <span className="text-xs font-semibold bg-amber-50 text-amber-700 px-2.5 py-1 rounded-md">One Time Purchase Lifetime License</span>
              </div>

              <h1 className="text-2xl lg:text-3xl font-bold text-slate-900 leading-snug" data-testid="product-title">{product.name}</h1>

              <div className="flex items-center gap-2 mt-2.5">
                <Stars value={product.rating || 5} />
                <span className="text-sm font-semibold text-slate-900">{product.rating || "5.0"}</span>
                <span className="text-sm text-slate-500">({(product.reviews || 0).toLocaleString()} reviews)</span>
              </div>

              {/* Includes */}
              {product.apps && product.apps.length > 0 && (
                <div className="mt-5" data-testid="includes-section">
                  <p className="text-sm font-semibold text-slate-700 mb-2">Includes:</p>
                  <div className="flex flex-wrap gap-2.5">
                    {product.apps.map((a) => (
                      <div key={a} className="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                        <img src={appIcons[a]} alt={APP_LABELS[a] || a} className="w-6 h-6 object-contain" />
                        <span className="text-xs font-medium text-slate-700">{APP_LABELS[a] || a}</span>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {/* Version selector */}
              {versions.length > 0 && (
                <div className="mt-5" data-testid="version-selector">
                  <p className="text-sm font-semibold text-slate-700 mb-2">Version: <span className="font-normal text-slate-500">{versionLabel(cur.version)}</span></p>
                  <div className="flex flex-wrap gap-2">
                    {versions.map((v) => {
                      const avail = versionAvailable(v);
                      return (
                        <button
                          key={v}
                          onClick={() => pickVersion(v)}
                          disabled={!avail}
                          title={avail ? undefined : "Not available for this configuration"}
                          data-testid={`version-option-${v}`}
                          className={optionClass(cur.version === v, avail)}
                        >
                          {versionLabel(v)}
                        </button>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* Edition selector */}
              {editions.length > 0 && (
                <div className="mt-4" data-testid="edition-selector">
                  <p className="text-sm font-semibold text-slate-700 mb-2">Edition: <span className="font-normal text-slate-500">{cur.edition}</span></p>
                  <div className="flex flex-wrap gap-2">
                    {editions.map((ed) => {
                      const avail = editionAvailable(ed);
                      return (
                        <button
                          key={ed}
                          onClick={() => pickEdition(ed)}
                          disabled={!avail}
                          title={avail ? undefined : "Not available for this configuration"}
                          data-testid={`edition-option-${ed.toLowerCase().replace(/\s+/g, "-")}`}
                          className={optionClass(cur.edition === ed, avail)}
                        >
                          {ed}
                        </button>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* OS selector */}
              {osOptions.length > 0 && (
                <div className="mt-4" data-testid="os-selector">
                  <p className="text-sm font-semibold text-slate-700 mb-2">Operating system: <span className="font-normal text-slate-500">{cur.os}</span></p>
                  <div className="flex flex-wrap gap-2">
                    {osOptions.map((os) => {
                      const avail = osAvailable(os);
                      return (
                        <button
                          key={os}
                          onClick={() => pickOS(os)}
                          disabled={!avail}
                          title={avail ? undefined : "Not available for this configuration"}
                          data-testid={`os-option-${os.toLowerCase()}`}
                          className={optionClass(cur.os === os, avail) + " px-5"}
                        >
                          {os}
                        </button>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* Price */}
              <div className="flex items-baseline gap-3 mt-6">
                <span className="text-4xl font-bold text-blue-700" data-testid="product-price">{format(product.price)}</span>
                {product.originalPrice && <span className="text-lg text-slate-400 line-through" data-testid="product-original-price">{format(product.originalPrice)}</span>}
              </div>

              <div className="flex items-center flex-wrap gap-4 mt-3">
                <span className="flex items-center gap-1.5 text-sm text-emerald-700 font-medium"><RotateCcw className="w-4 h-4" />30-Day Money Back Guarantee</span>
                <span className="flex items-center gap-1 text-sm text-orange-600 font-semibold" data-testid="sold-count"><Flame className="w-4 h-4" />Over {soldLabel(product.reviews)} Sold</span>
              </div>

              {/* Qty + Add to Cart + Buy Now */}
              <div className="mt-6 flex items-stretch gap-3 flex-wrap">
                <div className="flex items-center border border-slate-300 rounded-full overflow-hidden" data-testid="quantity-stepper">
                  <button onClick={() => setQty((q) => Math.max(1, q - 1))} className="px-3.5 h-12 text-slate-600 hover:bg-slate-100 transition" data-testid="qty-decrease" aria-label="Decrease quantity"><Minus className="w-4 h-4" /></button>
                  <span className="w-10 text-center font-semibold text-slate-900" data-testid="qty-value">{qty}</span>
                  <button onClick={() => setQty((q) => q + 1)} className="px-3.5 h-12 text-slate-600 hover:bg-slate-100 transition" data-testid="qty-increase" aria-label="Increase quantity"><Plus className="w-4 h-4" /></button>
                </div>
                <Button onClick={addAndToast} disabled={product.inStock === false} size="lg" className="flex-1 min-w-[150px] bg-blue-600 hover:bg-blue-700 rounded-full h-12 text-base" data-testid="add-to-cart-btn">
                  <ShoppingCart className="w-4 h-4 mr-1.5" />Add to Cart
                </Button>
                <Button onClick={() => { addToCart(product, qty); navigate("/cart"); }} disabled={product.inStock === false} size="lg" variant="outline" className="flex-1 min-w-[150px] border-2 border-blue-600 text-blue-700 hover:bg-blue-50 rounded-full h-12 text-base font-bold" data-testid="buy-now-btn">
                  <Zap className="w-4 h-4 mr-1.5" />Buy Now
                </Button>
              </div>

              {product.inStock === false ? (
                <p className="mt-3 text-sm text-red-600 flex items-center gap-1.5" data-testid="stock-status"><span className="w-2 h-2 rounded-full bg-red-500" />Currently Out of Stock — check back soon</p>
              ) : (
                <p className="mt-3 text-sm text-emerald-700 flex items-center gap-1.5" data-testid="stock-status"><span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" />In Stock - Ready for Instant Delivery</p>
              )}

              {/* Trust chips */}
              <div className="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-2 pt-5 border-t border-slate-200">
                {[
                  { i: Laptop, t: "1 Device" },
                  { i: Zap, t: "Instant Delivery" },
                  { i: ShieldCheck, t: "100% Genuine" },
                  { i: RotateCcw, t: "30-Day Guarantee" },
                ].map((f, i) => (
                  <div key={i} className="flex flex-col items-center gap-1.5 bg-slate-50 rounded-xl py-3 px-2 text-center">
                    <f.i className="w-5 h-5 text-blue-600" />
                    <span className="text-xs font-medium text-slate-700">{f.t}</span>
                  </div>
                ))}
              </div>

              {/* Verified reviews box */}
              <div className="mt-4 flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl px-4 py-3" data-testid="verified-reviews-box">
                <div className="flex items-center gap-2">
                  <BadgeCheck className="w-6 h-6 text-emerald-600" />
                  <div>
                    <p className="text-sm font-semibold text-slate-900">Verified Reviews</p>
                    <p className="text-xs text-slate-500">5,519 reviews</p>
                  </div>
                </div>
                <div className="flex items-center gap-2">
                  <span className="text-xl font-bold text-slate-900">4.6</span>
                  <Stars value={4.6} size="w-3.5 h-3.5" />
                </div>
              </div>
            </div>
          </div>

          {/* ============ PRODUCT DESCRIPTION ============ */}
          <div className="mt-8 bg-white rounded-2xl border border-slate-200 p-6 lg:p-10" data-testid="description-section">
            <h2 className="text-xl font-bold text-slate-900 mb-4">Product Description</h2>
            <p className="text-slate-700 leading-relaxed">
              {product.name} is a genuine one-time-purchase license with lifetime validity — no subscription costs, ever.
              {product.apps && product.apps.length > 0 && ` It includes ${product.apps.map((a) => APP_LABELS[a] || a).join(", ")} — everything you need to stay productive at home, school or work.`}
              {" "}Fully compatible with {isMac ? "macOS Big Sur and later" : "Windows 10 and Windows 11"}. Your official product key is emailed
              within minutes of purchase along with download links and activation instructions, backed by our free expert support.
            </p>
            <ul className="mt-5 grid sm:grid-cols-2 gap-x-8 gap-y-2.5">
              {descBullets.map((x) => (
                <li key={x} className="flex items-start gap-2 text-sm text-slate-700">
                  <span className="w-5 h-5 mt-0.5 shrink-0 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center"><Check className="w-3 h-3" /></span>{x}
                </li>
              ))}
            </ul>
            <div className="mt-6 flex flex-wrap gap-3">
              {["1-Time Purchase", "1 Desktop", cur.os].map((c) => (
                <span key={c} className="text-sm font-semibold bg-blue-50 text-blue-700 px-4 py-2 rounded-lg">{c}</span>
              ))}
            </div>
          </div>

          {/* ============ SYSTEM REQUIREMENTS ============ */}
          <div className="mt-8 bg-white rounded-2xl border border-slate-200 p-6 lg:p-10" data-testid="system-requirements-section">
            <h2 className="text-xl font-bold text-slate-900 mb-5">System Requirements</h2>
            <div className="grid sm:grid-cols-2 gap-3">
              {sysReq.map((r) => (
                <div key={r.k} className="flex items-center gap-3 bg-slate-50 rounded-xl px-4 py-3.5">
                  <r.icon className="w-5 h-5 text-blue-600 shrink-0" />
                  <div>
                    <p className="text-xs text-slate-500">{r.k}</p>
                    <p className="text-sm font-medium text-slate-900">{r.v}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* ============ NEED HELP + WHY BUY ============ */}
          <div className="mt-8 grid lg:grid-cols-2 gap-6">
            <div className="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-6 lg:p-8 text-white" data-testid="need-help-card">
              <h3 className="text-lg font-bold">Need help?</h3>
              <p className="text-blue-100 text-sm mt-1.5">Our dedicated support team is ready to take your call</p>
              <div className="mt-5 flex flex-wrap gap-3">
                <a href={`tel:${COMPANY.phone}`} className="flex items-center gap-2 bg-white text-blue-700 font-semibold text-sm px-4 py-2.5 rounded-full hover:bg-blue-50 transition" data-testid="call-us-btn"><Phone className="w-4 h-4" />Call us at {COMPANY.phone}</a>
                <Link to="/page/contact-us" className="flex items-center gap-2 border border-white/50 text-white font-semibold text-sm px-4 py-2.5 rounded-full hover:bg-white/10 transition" data-testid="email-us-btn"><Mail className="w-4 h-4" />Email us</Link>
              </div>
            </div>
            <div className="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8" data-testid="why-buy-card">
              <h3 className="text-lg font-bold text-slate-900 mb-4">Why Buy From Us?</h3>
              <div className="grid grid-cols-3 gap-3">
                {[
                  { i: ShieldCheck, t: "100% Genuine", s: "Official products", c: "text-emerald-600 bg-emerald-50" },
                  { i: Zap, t: "Instant Delivery", s: "Key in minutes", c: "text-amber-600 bg-amber-50" },
                  { i: RotateCcw, t: "30-Day Guarantee", s: "Full refund", c: "text-rose-600 bg-rose-50" },
                ].map((f) => (
                  <div key={f.t} className="text-center">
                    <div className={`w-10 h-10 mx-auto rounded-full flex items-center justify-center ${f.c}`}><f.i className="w-5 h-5" /></div>
                    <p className="text-sm font-semibold text-slate-900 mt-2">{f.t}</p>
                    <p className="text-xs text-slate-500">{f.s}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>

          {/* ============ MORE OPTIONS ============ */}
          <MoreOptionsSection items={moreOptions} categoryLabel={categoryLabel} />

          {/* ============ CUSTOMER REVIEWS ============ */}
          <ProductReviewsSection />

          {/* ============ COMPARE SIMILAR ============ */}
          <CompareSection product={product} compareItems={compareItems} />

          {/* ============ FAQ ============ */}
          <ProductFaqSection productName={product.name} faqs={productFaqs} />

          {/* ============ YOU MAY ALSO LIKE ============ */}
          <div className="mt-10 mb-4" data-testid="you-may-also-like-section">
            <div className="flex items-center justify-between mb-5">
              <h2 className="text-xl font-bold text-slate-900">You May Also Like</h2>
              <Link to="/shop" className="text-sm font-semibold text-blue-700 hover:underline" data-testid="view-all-link">View All</Link>
            </div>
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
              {youMayLike.map((p) => <ProductCard key={p.id} product={p} />)}
            </div>
          </div>
        </div>
      </main>
      <Footer />
    </>
  );
};

export default ProductDetail;
