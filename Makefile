.PHONY: dev serve queue kill

kill:
	@-pkill -f "php artisan" 2>/dev/null || true
	@echo "✅ Semua proses artisan sudah dimatikan"

dev:
	@echo "🚀 Starting Laravel development server..."
	@php artisan serve &
	@sleep 1
	@echo "🔄 Starting queue worker..."
	@php artisan queue:work

serve:
	@php artisan serve

queue:
	@php artisan queue:work
