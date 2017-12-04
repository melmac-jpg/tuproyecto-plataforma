// resources/assets/js/components/decorators/selectors.js

export default function select(paginator) {

    const tabulateByState = () => ({
        results: paginator.get('results').toJS(),
        isLoading: paginator.get('isLoading'),
        stale: paginator.get('stale')
    });

    return {
        tabulateByState
    }
}
