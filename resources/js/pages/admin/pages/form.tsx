import ResourceForm from '@/pages/admin/resources/form';

export default function PageForm({ fields, action, method }: { fields: any[]; action: string; method: string }) {
    return (
        <ResourceForm
            resource={{ title: 'Page', baseUrl: '/admin/pages', description: 'Create a page, then add and arrange sections in the page builder.' }}
            fields={fields}
            record={null}
            action={action}
            method={method}
        />
    );
}