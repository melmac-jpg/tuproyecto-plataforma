// resources/assets/js/components/decorators/selectors.js

export default function select(paginator) {

    const tabulateByState = () => ({
        results: paginator.get('results').toJS(),
        isLoading: paginator.get('isLoading'),
        stale: paginator.get('stale')
    });

    const tabulateList = () => ({
        results: paginator.get('results').toJS(),
        isLoading: paginator.get('isLoading'),
        isAdding: paginator.get('isAdding')
    })

    const filterData = () => ({
        isLoading: paginator.get('isLoading'),
        stale: paginator.get('stale'),
        filters: paginator.get('filters').toJS(),
        sort: paginator.get('sort'),
        sortReverse: paginator.get('sortReverse')
    });

    return {
        tabulateByState,
        tabulateList,
        filterData
    }
}
