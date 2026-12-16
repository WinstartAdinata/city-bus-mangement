<script>
    window.seatClassColor = (className) => {
        const colors = {
            standard: {
                available: 'border-sky-300 bg-sky-50 text-sky-800 hover:border-sky-500',
                taken: 'border-sky-200 bg-sky-200 text-sky-500 line-through cursor-not-allowed',
                swatch: 'border-sky-400 bg-sky-300',
            },
            executive: {
                available: 'border-amber-300 bg-amber-50 text-amber-800 hover:border-amber-500',
                taken: 'border-amber-200 bg-amber-200 text-amber-600 line-through cursor-not-allowed',
                swatch: 'border-amber-400 bg-amber-300',
            },
            president: {
                available: 'border-violet-300 bg-violet-50 text-violet-800 hover:border-violet-500',
                taken: 'border-violet-200 bg-violet-200 text-violet-500 line-through cursor-not-allowed',
                swatch: 'border-violet-400 bg-violet-300',
            },
        };

        const fallback = {
            available: 'border-gray-300 bg-white text-gray-700 hover:border-blue-500',
            taken: 'border-gray-300 bg-gray-200 text-gray-400 line-through cursor-not-allowed',
            swatch: 'border-gray-400 bg-gray-300',
        };

        return colors[String(className ?? '').trim().toLowerCase()] ?? fallback;
    };
</script>
