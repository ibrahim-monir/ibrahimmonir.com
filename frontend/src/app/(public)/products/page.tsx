import type { Metadata } from "next";
import { Package } from "lucide-react";
import ProductsClient from "./ProductsClient";

export const metadata: Metadata = {
  title: "Products",
  description: "Free apps and WordPress/WooCommerce plugins built by Ibrahim Monir, including the Amanat savings challenge Android app.",
};

export default function ProductsPage() {
  return (
    <div className="py-20">
      <div className="container">
        <div className="text-center mb-16">
          <span className="badge mb-4 inline-flex">
            <Package size={13} /> Products
          </span>
          <h1 className="section-title mb-4">Apps, Plugins &amp; Tools</h1>
          <p className="section-subtitle mx-auto">
            Products I built and use myself — from the Amanat savings app to free WordPress and WooCommerce plugins.
          </p>
        </div>

        <ProductsClient />
      </div>
    </div>
  );
}
