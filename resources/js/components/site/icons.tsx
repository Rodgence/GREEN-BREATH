import {
    GraduationCap,
    HeartPulse,
    Leaf,
    Recycle,
    Sun,
    TreePine,
    TrendingUp,
    type LucideIcon,
} from 'lucide-react';

const icons: Record<string, LucideIcon> = {
    Leaf,
    TreePine,
    Sun,
    Recycle,
    GraduationCap,
    HeartPulse,
    TrendingUp,
};

export default function ProgrammeIcon({ name, className = 'h-6 w-6' }: { name?: string | null; className?: string }) {
    const Icon = (name && icons[name]) || Leaf;

    return <Icon className={className} />;
}
