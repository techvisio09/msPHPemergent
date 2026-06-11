import React, { useEffect, useRef, useState } from "react";
import { Link, useSearchParams } from "react-router-dom";
import Header from "../components/Header";
import Footer from "../components/Footer";
import { Button } from "../components/ui/button";
import { CheckCircle2, Loader2, AlertTriangle, Mail } from "lucide-react";
import api from "../lib/api";
import { useCart } from "../context/CartContext";
import { useCurrency } from "../context/CurrencyContext";

const MAX_ATTEMPTS = 8;
const POLL_INTERVAL = 2000;

export default function CheckoutSuccess() {
  const [params] = useSearchParams();
  const sessionId = params.get("session_id");
  const { clear } = useCart();
  const { format } = useCurrency();
  const [state, setState] = useState({ phase: "checking", order: null });
  const cleared = useRef(false);

  useEffect(() => {
    if (!sessionId) {
      setState({ phase: "error", order: null });
      return;
    }
    let cancelled = false;
    const poll = async (attempt) => {
      if (cancelled) return;
      if (attempt >= MAX_ATTEMPTS) {
        setState({ phase: "timeout", order: null });
        return;
      }
      try {
        const { data } = await api.get(`/api/payments/checkout/status/${sessionId}`);
        if (cancelled) return;
        if (data.payment_status === "paid") {
          if (!cleared.current) { cleared.current = true; clear(); }
          setState({ phase: "paid", order: data.order });
          return;
        }
        if (data.status === "expired") {
          setState({ phase: "expired", order: null });
          return;
        }
        setTimeout(() => poll(attempt + 1), POLL_INTERVAL);
      } catch (e) {
        if (!cancelled) setState({ phase: "error", order: null });
      }
    };
    poll(0);
    return () => { cancelled = true; };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [sessionId]);

  return (
    <>
      <Header />
      <main className="min-h-[70vh] bg-slate-50 flex items-center justify-center px-4 py-14">
        <div className="max-w-lg w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
          {state.phase === "checking" && (
            <div data-testid="payment-checking">
              <Loader2 className="w-12 h-12 text-blue-600 animate-spin mx-auto" />
              <h1 className="text-xl font-bold text-slate-900 mt-4">Confirming your payment…</h1>
              <p className="text-sm text-slate-500 mt-1">This usually takes a few seconds. Please don't close this page.</p>
            </div>
          )}
          {state.phase === "paid" && state.order && (
            <div data-testid="payment-success">
              <CheckCircle2 className="w-14 h-14 text-emerald-500 mx-auto" />
              <h1 className="text-2xl font-bold text-slate-900 mt-4">Thank you, {state.order.customer?.first_name}!</h1>
              <p className="text-sm text-slate-500 mt-1">Your payment was successful.</p>
              <div className="mt-5 bg-slate-50 rounded-xl p-4 text-left space-y-2 text-sm">
                <div className="flex justify-between"><span className="text-slate-500">Order Number</span><span className="font-bold" data-testid="success-order-number">#{state.order.order_number}</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Email</span><span className="font-semibold">{state.order.email}</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Total Paid</span><span className="font-bold text-blue-700">{format(state.order.total)}</span></div>
              </div>
              <p className="mt-4 text-xs text-slate-500 flex items-center justify-center gap-1.5">
                <Mail className="w-3.5 h-3.5" />License key(s) will arrive at {state.order.email} within 15-30 minutes.
              </p>
              <Link to="/shop"><Button className="mt-6 bg-blue-600 hover:bg-blue-700 rounded-full px-8">Continue Shopping</Button></Link>
            </div>
          )}
          {(state.phase === "expired" || state.phase === "error" || state.phase === "timeout") && (
            <div data-testid="payment-failed">
              <AlertTriangle className="w-12 h-12 text-amber-500 mx-auto" />
              <h1 className="text-xl font-bold text-slate-900 mt-4">
                {state.phase === "expired" ? "Payment session expired" : state.phase === "timeout" ? "Still processing…" : "We couldn't confirm your payment"}
              </h1>
              <p className="text-sm text-slate-500 mt-2">
                {state.phase === "timeout"
                  ? "Your payment may still be processing. Check your email for confirmation, or contact support."
                  : "No charge was made if the payment didn't complete. You can try again."}
              </p>
              <div className="mt-6 flex gap-3 justify-center">
                <Link to="/checkout"><Button variant="outline" className="rounded-full px-6">Back to Checkout</Button></Link>
                <Link to="/cart"><Button className="bg-blue-600 hover:bg-blue-700 rounded-full px-6">View Cart</Button></Link>
              </div>
            </div>
          )}
        </div>
      </main>
      <Footer />
    </>
  );
}
