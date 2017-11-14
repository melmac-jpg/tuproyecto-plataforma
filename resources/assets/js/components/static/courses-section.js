// resources/assets/js/components/static/courses-section.js
import React, { Component } from 'react';
import PropTypes from 'prop-types';
import { bindActionCreators } from 'redux';
import { connect } from 'react-redux';
import tabulateByState from '../decorators/tabulateByState';
import { withRouter } from 'react-router-dom';
import laroute from '../../helpers/laroute';
import { actionCreators } from '../../stores/course';
import Misc, { imageDefault } from '../../helpers/misc';
import { thumbs } from '../../helpers/states';

// app components
import NoResults from '../no-results';

const renderCourses = ({ ellipsisToRef }) => {
    return (course, i) => (
        <li key={i}>
            <a
                href={ Misc.urlFull(laroute.route('aprende.categoria.curso', {
                    type: course.urlTipoCurso,
                    category: course.urlCategoriaCurso,
                    course: course.urlCurso
                })) }
                className="card-courses-summary card-data-info"
            >
                <ul className="inline-list-grid align-top no-bullet">
                    <li className="has-image">
                        <img src={course.imagenCurso} className="rounded-img size40" onError={e => { imageDefault(e.target, thumbs.global()) }} />
                    </li>
                    <li>
                        <p className="text-sm dark-text" style={styles.textCourse} ref={node => { ellipsisToRef(node); }}>{course.nombreCurso}</p>
                    </li>
                </ul>
            </a>
        </li>
    );
};

const CoursesSection = ({ results, isLoading}) => {

    const ellipsisToRef = el => {
        let $el = $(el);

        if( $el.length && ({}).hasOwnProperty.call($.fn, 'dotdotdot') ) {
            $el.dotdotdot();
        }
    };

    return(
        <div className="courses-summary-section panel-content with-title radius">
            <h6 className="title-panel white-bg lighter-header clean-bottom text-sm gray-base-text">Cursos que te pueden interesar</h6>
            <div className="content-courses-summary content-data-list">
                { !isLoading &&
                    !results.length &&
                        <NoResults hasResults={false} message={`No hay cursos para el canal`} />
                }
                <ul className="courses-section-list no-bullet">
                    { results.map(renderCourses({
                        ellipsisToRef
                    })) }
                </ul>
            </div>
            <div className="panel-action">
                <ul className="inline-list-grid align-center text-sm">
                    <li className="text-left">
                        <a href={ Misc.urlFull(laroute.route('aprende.index')) }>Ver más</a>
                    </li>
                </ul>
            </div>
        </div>
    );
};

CoursesSection.propTypes = {
    results: PropTypes.arrayOf(
        PropTypes.object
    ).isRequired,
    isLoading: PropTypes.bool.isRequired,
    listId: PropTypes.string.isRequired
};

CoursesSection.defaultProps = {
    isLoading: false,
    listId: '',
    results: []
};

const styles = {
    textCourse: {
        overflow: 'hidden',
        maxHeight: '50px'
    }
};

const mapDispatchToProps = dispatch => bindActionCreators({
    loadByState: actionCreators.loadShallowesByChannel
}, dispatch);

export default withRouter( connect(null, mapDispatchToProps)(tabulateByState(CoursesSection)) )
