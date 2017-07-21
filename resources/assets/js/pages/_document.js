// ./pages/_document.js
import Document, { Head, Main, NextScript } from 'next/document'
import flush from 'styled-jsx/server'

export default class MyDocument extends Document {
	static getInitialProps ({ renderPage }) {
		const { chunks } = renderPage()
		const styles = flush()
		return { chunks, styles }
	}

	render () {
		return (
			<body>
				<div className="main-content">
					<Head>
						<style>{`#main-wrap { position:relative }`}</style>
					</Head>
					{this.props.customValue}
					<Main />
					<NextScript />
				</div>
			</body>
		)
	}
}
