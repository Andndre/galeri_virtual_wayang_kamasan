import "./bootstrap";
import React from "react";
import { createRoot } from "react-dom/client";

// Import komponen React Anda
import PaintApp from "./components/PaintApp";

// Mount React components
document.addEventListener("DOMContentLoaded", () => {
    // Cari semua elemen dengan data-react-component
    const paintAppElement = document.getElementById("paint-app-root");
    if (paintAppElement) {
        const root = createRoot(paintAppElement);
        root.render(<PaintApp />);
    }
});
