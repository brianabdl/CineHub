import { useForm } from '@inertiajs/react';
import { store as storeReview } from '@/routes/reviews';
import { Button } from './button';
import { StarRatingInput } from './star-rating-input';

/** Inline "write a review" form — posts via Inertia useForm — DESIGN.md §15.8. */
export function ReviewForm({ movieSlug }: { movieSlug: string }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        rating: 0,
        body: '',
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        post(storeReview(movieSlug).url, {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    };

    return (
        <form onSubmit={submit} className="rounded-[12px] bg-reel-charcoal p-5">
            <h3 className="text-lg font-semibold text-screen">
                Write a review
            </h3>

            <div className="mt-4">
                <StarRatingInput
                    value={data.rating}
                    onChange={(rating) => setData('rating', rating)}
                />
                {errors.rating && (
                    <p className="mt-1 text-sm text-error">{errors.rating}</p>
                )}
            </div>

            <textarea
                value={data.body}
                onChange={(event) => setData('body', event.target.value)}
                rows={4}
                placeholder="Share what you thought — no spoilers."
                className="mt-4 w-full rounded-[8px] border border-reel-filmstrip bg-reel-spotlight p-3 text-[15px] text-screen transition placeholder:text-faded focus:border-amber focus:ring-[3px] focus:ring-amber/10 focus:outline-none"
            />
            {errors.body && (
                <p className="mt-1 text-sm text-error">{errors.body}</p>
            )}

            <div className="mt-4 flex justify-end">
                <Button type="submit" disabled={processing}>
                    {processing ? 'Saving…' : 'Post review'}
                </Button>
            </div>
        </form>
    );
}
