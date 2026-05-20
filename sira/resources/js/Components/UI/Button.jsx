import { cn } from '@/Lib/utils';

export function Button({ children, variant = 'primary', size = 'md', className, ...props }) {
    const variants = {
        primary: 'bg-blue-700 text-white hover:bg-blue-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2',
        secondary: 'bg-gray-100 text-gray-700 hover:bg-gray-200',
        outline: 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
        ghost: 'text-gray-600 hover:bg-gray-100',
        danger: 'bg-red-600 text-white hover:bg-red-700'
    };

    const sizes = {
        sm: 'px-3 py-1.5 text-sm',
        md: 'px-4 py-2 text-sm',
        lg: 'px-5 py-2.5 text-base'
    };

    return (
        <button className={cn("rounded-lg font-medium transition-colors", variants[variant], sizes[size], className)} {...props}>
            {children}
        </button>
    );
}