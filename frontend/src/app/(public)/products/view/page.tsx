import type { Metadata } from "next";
import ProductLandingClient from "../[slug]/ProductLandingClient";

export const metadata: Metadata = {
  title: "Product",
};

// Landing shell for products added in the admin after the last deploy:
// .htaccess rewrites unknown /products/{slug} URLs here, and the client
// reads the slug from the URL and renders the product from the API.
export default function ProductViewPage() {
  return <ProductLandingClient />;
}
