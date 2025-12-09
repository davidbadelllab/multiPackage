declare function route(name: string, params?: any): string;

export interface User {
  id: number;
  name: string;
  email: string;
}

declare module '@inertiajs/vue3' {
  export interface PageProps {
    auth: {
      user: User;
    };
  }

  export function usePage<T extends PageProps = PageProps>(): {
    props: T;
  };

  export const Head: any;
}
