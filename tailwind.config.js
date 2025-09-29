    // tailwind.config.js
    module.exports = {
      content: [
        "./assets/**/*.{js,ts,jsx,tsx}",
        "./templates/**/*.html.twig", // Important: include your Twig templates
      ],
      theme: {
        extend: {},
      },
      plugins: [],
    };