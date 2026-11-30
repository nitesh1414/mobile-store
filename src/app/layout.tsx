import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: {
    default: "MobiStock · Mobile Store ERP",
    template: "%s · MobiStock",
  },
  description:
    "Modern stock, sales and inventory management for mobile phone stores — IMEI-tracked handsets, accessories, GST invoicing, purchasing and finance.",
  applicationName: "MobiStock",
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en">
      <body className="antialiased">{children}</body>
    </html>
  );
}
