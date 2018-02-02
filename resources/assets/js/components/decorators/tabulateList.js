// resources/assets/js/components/decorators/tabulateList.js
import { decorators } from '@orange-marmalade/paginate-this';
import select from './selectors';

export default function tabulateList(Component) {
    return decorators.decorate(Component, props => select(props.paginator).tabulateList())
}
