import React, { useState, useRef, useEffect } from "react";
import { MessageCircle, X, Send, Phone, Sparkles, PhoneCall, Headset } from "lucide-react";
import { COMPANY } from "../data/company";

const API = process.env.REACT_APP_BACKEND_URL;

const getSessionId = () => {
  let id = localStorage.getItem("ucode_chat_session");
  if (!id) {
    id = (crypto.randomUUID && crypto.randomUUID()) || `s-${Date.now()}-${Math.random().toString(36).slice(2)}`;
    localStorage.setItem("ucode_chat_session", id);
  }
  return id;
};

const TypingDots = () => (
  <span className="inline-flex gap-1 items-center py-1">
    {[0, 1, 2].map((i) => (
      <span key={i} className="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style={{ animationDelay: `${i * 0.15}s` }} />
    ))}
  </span>
);

// Reads the SSE token stream from /api/chat and calls onText with the
// accumulated, display-safe text (the [LEAD] capture marker is hidden).
const streamChat = async (sessionId, message, onText) => {
  const res = await fetch(`${API}/api/chat`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ session_id: sessionId, message }),
  });
  if (!res.ok || !res.body) throw new Error("bad response");

  const reader = res.body.getReader();
  const dec = new TextDecoder();
  let buf = "";
  let full = "";
  while (true) {
    const { done, value } = await reader.read();
    if (done) break;
    buf += dec.decode(value, { stream: true });
    const parts = buf.split("\n\n");
    buf = parts.pop();
    for (const part of parts) {
      if (!part.startsWith("data: ")) continue;
      let data;
      try { data = JSON.parse(part.slice(6)); } catch { continue; }
      if (!data.t) continue;
      full += data.t;
      const markerAt = full.indexOf("[LEAD]");
      const visible = markerAt === -1 ? full : full.slice(0, markerAt);
      onText(visible.trimStart());
    }
  }
};

// Inline lead-capture form shown inside the chat before the conversation starts
const LeadForm = ({ onSubmitted }) => {
  const [form, setForm] = useState({ name: "", email: "", phone: "" });
  const [busy, setBusy] = useState(false);
  const set = (k) => (e) => setForm((f) => ({ ...f, [k]: e.target.value }));
  const valid = form.name.trim() && /\S+@\S+\.\S+/.test(form.email) && form.phone.trim().length >= 7;

  const submit = async (callback) => {
    if (!valid || busy) return;
    setBusy(true);
    try {
      await fetch(`${API}/api/leads`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ session_id: getSessionId(), ...form, callback_requested: callback }),
      });
    } catch { /* lead capture best-effort */ }
    localStorage.setItem("ucode_lead_done", "1");
    onSubmitted(callback, form);
    setBusy(false);
  };

  return (
    <div className="bg-white border border-blue-100 rounded-xl p-3 shadow-sm" data-testid="chat-lead-form">
      <div className="text-[12px] font-semibold text-slate-900 mb-2">Let's get you connected — fill in your details:</div>
      <div className="space-y-2">
        <input value={form.name} onChange={set("name")} placeholder="Full name" className="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" data-testid="lead-name-input" />
        <input value={form.email} onChange={set("email")} type="email" placeholder="Email address" className="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" data-testid="lead-email-input" />
        <input value={form.phone} onChange={set("phone")} placeholder="Phone number" className="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-blue-500" data-testid="lead-phone-input" />
      </div>
      <div className="mt-2.5 grid grid-cols-1 gap-1.5">
        <button onClick={() => submit(true)} disabled={!valid || busy}
          className="flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-40 text-white text-xs font-semibold rounded-lg py-2 transition" data-testid="lead-callback-btn">
          <PhoneCall className="w-3.5 h-3.5" />Request a Callback
        </button>
        <a href={`tel:${COMPANY.phone}`} onClick={() => valid && submit(false)}
          className="flex items-center justify-center gap-1.5 border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-semibold rounded-lg py-2 transition" data-testid="lead-call-btn">
          <Phone className="w-3.5 h-3.5" />Call {COMPANY.phone}
        </a>
      </div>
      <button onClick={() => { localStorage.setItem("ucode_lead_done", "1"); onSubmitted(null, null); }}
        className="mt-1.5 w-full text-[10px] text-slate-400 hover:text-slate-600" data-testid="lead-skip-btn">Skip — just ask a question</button>
    </div>
  );
};

const JivoChat = () => {
  const [open, setOpen] = useState(false);
  const [input, setInput] = useState("");
  const [busy, setBusy] = useState(false);
  const [showLeadForm, setShowLeadForm] = useState(() => !localStorage.getItem("ucode_lead_done"));
  const [messages, setMessages] = useState([
    { from: "agent", text: "Hi there! 👋 Welcome to UCODE SOFTTECH AI — ask me anything about Microsoft Office, Windows, antivirus, pricing or installation." },
  ]);
  const bottomRef = useRef(null);
  const sessionId = useRef(getSessionId());

  useEffect(() => {
    if (open) bottomRef.current?.scrollIntoView({ behavior: "smooth" });
  }, [messages, open, showLeadForm]);

  // Allow other components (e.g. order success page) to open the chat
  useEffect(() => {
    const handler = () => setOpen(true);
    window.addEventListener("ucode-open-chat", handler);
    return () => window.removeEventListener("ucode-open-chat", handler);
  }, []);

  const onLeadSubmitted = (callbackRequested, form) => {
    setShowLeadForm(false);
    if (callbackRequested === true) {
      setMessages((m) => [...m,
        { from: "user", text: `Name: ${form.name}\nEmail: ${form.email}\nPhone: ${form.phone}\n→ Requested a callback` },
        { from: "agent", text: "✅ You're now connected with our live support team." },
        { from: "agent", text: `📞 Our agent is going to call you shortly — please be near your phone (${form.phone}).\n\nIn the meantime, I can help you right here with purchase assistance or the installation guide. What do you need?` },
      ]);
    } else if (callbackRequested === false) {
      setMessages((m) => [...m,
        { from: "user", text: `Name: ${form.name}\nEmail: ${form.email}\nPhone: ${form.phone}` },
        { from: "agent", text: `Great, ${form.name.split(" ")[0]}! Call us now at ${COMPANY.phone} (Mon–Sat 9 AM–6 PM EST) and our team will assist you right away. I'm also here if you'd like to chat.` },
      ]);
    } else {
      setMessages((m) => [...m, { from: "agent", text: "No problem! Ask me anything — products, pricing, installation, activation… I'm here to help. 😊" }]);
    }
  };

  const send = async (e) => {
    e.preventDefault();
    const text = input.trim();
    if (!text || busy) return;
    setInput("");
    setBusy(true);
    setMessages((m) => [...m, { from: "user", text }, { from: "agent", text: "", typing: true }]);

    const setLastAgentText = (value) =>
      setMessages((m) => {
        const c = [...m];
        c[c.length - 1] = { from: "agent", text: value };
        return c;
      });

    try {
      await streamChat(sessionId.current, text, setLastAgentText);
      // finalize: replace with fallback if nothing arrived
      setMessages((m) => {
        const c = [...m];
        const last = c[c.length - 1];
        if (last.from === "agent" && !last.text) {
          c[c.length - 1] = { from: "agent", text: `Please call us toll-free at ${COMPANY.phone} (Mon–Fri 9 AM–6 PM EST) and a sales expert will help you.` };
        }
        return c;
      });
    } catch {
      setLastAgentText(`Sorry, I couldn't connect just now. Please call us toll-free at ${COMPANY.phone} (Mon–Fri 9 AM–6 PM EST), or try again in a moment.`);
    } finally {
      setBusy(false);
    }
  };

  return (
    <div className="fixed bottom-24 right-5 z-40 flex items-center gap-2">
      {!open && (
        <button onClick={() => setOpen(true)} className="flex items-center gap-2 bg-white shadow-xl rounded-full pl-2 pr-4 py-2 border border-slate-200 hover:shadow-2xl transition" data-testid="chat-open-btn">
          <span className="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center relative">
            <Sparkles className="w-4 h-4" />
            <span className="absolute top-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-white animate-pulse" />
          </span>
          <span className="text-sm font-semibold text-slate-900 hidden sm:inline">UCODE SOFTTECH AI — Ask Anything</span>
        </button>
      )}
      {open && (
        <div className="w-[320px] sm:w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden" data-testid="chat-panel">
          <div className="bg-gradient-to-r from-indigo-600 to-blue-600 text-white p-4 flex items-center justify-between">
            <div>
              <div className="font-semibold flex items-center gap-1.5"><Sparkles className="w-4 h-4" />UCODE SOFTTECH AI</div>
              <div className="text-[11px] opacity-90 flex items-center gap-1"><span className="w-2 h-2 bg-emerald-400 rounded-full" />Ask anything · Max, AI assistant</div>
            </div>
            <button onClick={() => setOpen(false)} data-testid="chat-close-btn"><X className="w-4 h-4" /></button>
          </div>

          <div className="p-3 bg-slate-50 h-64 overflow-y-auto space-y-2 text-sm" data-testid="chat-messages">
            {messages.map((m, i) => (
              <div key={i} className={`flex ${m.from === "user" ? "justify-end" : "justify-start"}`}>
                <div className={`max-w-[85%] p-2.5 rounded-lg shadow-sm leading-snug whitespace-pre-wrap ${m.from === "user" ? "bg-blue-600 text-white" : "bg-white text-slate-700"}`}>
                  {m.text || <TypingDots />}
                </div>
              </div>
            ))}
            {showLeadForm && <LeadForm onSubmitted={onLeadSubmitted} />}
            <div ref={bottomRef} />
          </div>

          {/* Have a Question? */}
          <div className="px-3 py-2.5 bg-blue-50 border-t border-slate-200 flex items-center gap-2.5" data-testid="chat-question-block">
            <Headset className="w-4 h-4 text-blue-700 shrink-0" />
            <div className="text-[11px] leading-tight text-slate-600">
              <span className="font-semibold text-slate-900">Prefer to talk?</span> Mon–Sat 9 AM–6 PM EST{" "}
              <a href={`tel:${COMPANY.phone}`} className="font-bold text-blue-700">{COMPANY.phone}</a>
            </div>
          </div>

          <form onSubmit={send} className="p-3 border-t border-slate-200 flex gap-2">
            <input
              value={input}
              onChange={(e) => setInput(e.target.value)}
              className="flex-1 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Ask anything..."
              data-testid="chat-input"
            />
            <button type="submit" disabled={busy} className="w-9 h-9 shrink-0 rounded-lg bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white flex items-center justify-center transition" data-testid="chat-send-btn" aria-label="Send message">
              <Send className="w-4 h-4" />
            </button>
          </form>
        </div>
      )}
    </div>
  );
};

export default JivoChat;
