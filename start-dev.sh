#!/bin/bash
# Start Laravel dev server and Vite concurrently
npx concurrently -k \
  "php artisan serve --host=0.0.0.0 --port=5000" \
  "npm run dev"
