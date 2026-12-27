# Changelog

## [1.1.11](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.10...v1.1.11) (2026-12-27)


### Bug Fixes

* remove config options that had no effect ([f6e6ee2](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/f6e6ee289ba768c563406bee91d3b8b962b2afc8)), refs [#46](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/issues/46)
* remove config options that had no effect and run PHPStan in CI ([4921a18](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/4921a185055600d597c5a47e0faee1305a0775e3))

## [1.1.10](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.9...v1.1.10) (2026-12-27)


### Bug Fixes

* keep an Authorization header set by the caller ([05138fa](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/05138fa618282d11294b0b6bab92a723e213bacc))
* name missing OAuth credentials before sending a token request ([85d13ac](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/85d13ac93bd3dbf27549a35b4b8c781e06936326))
* token edge cases of the shared connector ([b3785b3](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b3785b32cf49ecccb2262c89db75cc8f57e787ec))
* use one connector per container ([d55bd94](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/d55bd94437af7743b27cfd0ef784904aaef60905))

## [1.1.9](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.8...v1.1.9) (2026-12-27)


### Bug Fixes

* align the client with the published API documentation ([c58fac9](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/c58fac9d5a79b144202e2f345416a242f0bd3c5e))
* assume the documented 60 second lifetime for tokens without expires_in ([b508caa](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b508caa9bd5ca1eeea13aeba37f91cd0c5ef95a6))
* authenticate services resolved from the container ([ce3625e](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/ce3625eb5e2545642790e03577100e2c39b04d52)), refs [#35](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/issues/35)
* check image and branding before creating a postcard ([986c64d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/986c64de072493b27e042e15c0a86e1a78774548)), refs [#34](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/issues/34)
* describe every documented API error code ([39135bb](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/39135bb2fbf7422bd72c3a505e4556c5264db3a2))
* make the connector's OAuth methods work with current Saloon ([43d8e34](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/43d8e3409f805790ba1f26a1cdfb1e02735dc59b))
* make the connector's OAuth methods work with current Saloon ([08e1a14](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/08e1a14db0624e2c9c765880899f66eca4915216)), refs [#39](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/issues/39)
* report the remaining quota from freeToSendPostcards ([dc8b8ce](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/dc8b8cee27a9e3499af8837bfbbd0d1bf257bf98))
* resolve the OAuth token for every request ([e09ddbc](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/e09ddbc58c222d40d2d3b4d1a98dd52a5e5e2948)), refs [#28](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/issues/28)
* stop using cached OAuth tokens after they expire ([263243d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/263243d5a386e4c0d3d63a4e7ee9df2744d85f45))
* validate before creating a postcard and authenticate container services ([2bf65db](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/2bf65dbee5a7ba5e36278581c93ec056be385762))

## [1.1.8](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.7...v1.1.8) (2026-08-17)


### Miscellaneous Chores

* **deps:** bump actions/checkout from 6 to 7 ([b71d10f](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b71d10f90e3e96ed6119756609cb31f37551345d))
* **deps:** bump actions/checkout from 6 to 7 ([93a1cfa](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/93a1cfa86334bfe528ca6cf855da818e88d50c6a))
* **deps:** bump googleapis/release-please-action from 4 to 5 ([d259f32](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/d259f325e986150bbd83712733207d7449bd8007))
* **deps:** bump googleapis/release-please-action from 4 to 5 ([b5b6766](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b5b676613e9c0a5250074372a629cc1b9e9d7f1a))

## [1.1.7](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.6...v1.1.7) (2026-04-26)


### Miscellaneous Chores

* **deps:** bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 ([556bf8b](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/556bf8b5bf4782fd5ed05946261c2cdb2a78301e))
* **deps:** bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 ([4fedc34](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/4fedc34cfacdcf448dad964c1902026177c8bfca))

## [1.1.6](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.5...v1.1.6) (2026-03-31)


### Bug Fixes

* **deps:** bump saloonphp/saloon dependency from version 3.0 to 4.0 ([45cfb58](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/45cfb589026140be355c90c6ca68083c6cf84f1c))
* **deps:** update saloonphp/saloon dependency from version 3.0 to 4.0 ([67d8208](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/67d820853dabf757a73fb371b293dd204146ce88))


### Miscellaneous Chores

* **deps:** bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 ([ea8df41](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/ea8df412fad90875e00225b1e792e8804924c231))
* **deps:** bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 ([8e5e36d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/8e5e36ddf8d97ec3039ae37ee69c1ae21641d4da))
* **README:** update CI badge to reflect new GitHub Actions workflow ([cf9c8cc](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/cf9c8cc0c102b24b73cc5e9a3dd15c1934ced67d))

## [1.1.5](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.4...v1.1.5) (2026-01-21)


### Bug Fixes

* **PostcardChannel:** enhance error message for invalid PostcardMessage instance ([89b6af7](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/89b6af73244fecda6c24a89ed0fa888b155a571a))


### Miscellaneous Chores

* **deps:** bump actions/checkout from 5 to 6 ([a52faa0](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/a52faa0b0392520e0a72631e424db921208d3ecc))

## [1.1.4](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.3...v1.1.4) (2026-01-21)


### Miscellaneous Chores

* **deps:** bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 ([0373ad0](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/0373ad0ea50b69083f4f3ff2617ec557e0cae6dd))
* **deps:** bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 ([708b984](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/708b9845faa31436536f606e3a33ef91795b2a9f))

## [1.1.3](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.2...v1.1.3) (2025-11-07)


### Miscellaneous Chores

* **deps:** bump actions/checkout from 4 to 5 ([5eebe26](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/5eebe26efcf506d183d43894249ac133ea6bcad8))
* **deps:** bump actions/checkout from 4 to 5 ([39013da](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/39013da0e50a7bd2122b53d5a94aa6866b35379c))
* **deps:** bump stefanzweifel/git-auto-commit-action from 6 to 7 ([1847d8c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/1847d8ccf756dc0af564b3dd8393d816ad903f27))
* **deps:** bump stefanzweifel/git-auto-commit-action from 6 to 7 ([7117972](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/711797230cbfebcfecd1b5ea2cb24ec9eea434f2))

## [1.1.2](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.1...v1.1.2) (2025-09-01)


### Miscellaneous Chores

* fix CI ([53d902c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/53d902c056969814552a28b2d866178683c6966b))

## [1.1.1](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.0...v1.1.1) (2025-09-01)


### Bug Fixes

* update README with revised Swiss Post API configuration ([b5509c8](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b5509c8dbacc2f588156ff5d1f17e12746049681))

## [v1.1.0](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.1.0...v1.1.0) - 2025-08-27

### Features

- enhance PostcardMessage and PostcardChannel with branding support

## [1.1.0](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/compare/v1.0.0...v1.1.0) (2025-08-27)

### Features

* enhance PostcardMessage and PostcardChannel with branding support ([8fa609d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/8fa609d5767982f89a37516ca14643abe38a5d19))

### Miscellaneous Chores

* add orchestra/testbench dependency ([3c3b07e](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/3c3b07e95f124d14812cad6cd0149f2234025653))
* enhance GitHub Actions workflow for release management ([3ed1c9c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/3ed1c9c1d9f5c73935ce32a38f43614c8f607044))
* remove testbench commands ([ca4501d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/ca4501d50c307ee81083272bb9222c5fce5bc33b))

## 1.0.0 (2025-08-27)

### Features

* add API debugging features and improve error handling in SwissPostConnector ([579206c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/579206c5d9f23785ae1a623631978164dee9b54a))
* adds Laravel notification channel ([0cd019a](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/0cd019a679f27e36afc61baa4609e682fe3dca60))
* api client implementation ([a857641](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/a857641732577132721718a1637c7caad00a596a))
* demo-app ([70c3995](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/70c3995ca77a3f941a5dea7774885c75482ef0a0))
* **demo-app:** enhance branding options in postcard creation process ([85b8258](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/85b8258035a213cc50132b1d93bbf5a69195d6d9))
* **demo-app:** implement step-by-step postcard creation process ([cf4b578](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/cf4b578b8ce50524a37f1c26fbed8347974f943d))
* enhance Swiss Post Postcard API client with OAuth2 support and testing interface ([36a8c1d](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/36a8c1d2d333289862d14dd674df9ed1f8761c3b))
* **github:** add release automation configuration and workflow ([5ebeef7](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/5ebeef7291fae30a0de727c5147b64c4272d937e))
* implement HasBody and AcceptsJson traits in request classes for improved API handling ([b28e577](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/b28e57777ba10054f3cad35bfcc4568c3154d66f))
* implement HasBody interface in UploadImageRequest for multipart handling ([03c2639](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/03c26396b279a97f8897646736c8751bf0a69dd9))
* install saloon ([80f7c2b](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/80f7c2b766736051b4f20a29ab85fe736f5a769e))
* package configured ([0e73896](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/0e738963526da947358726f1caabb3a2b763f03a))
* **tests:** add branding and stamp images for testing ([140a2d2](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/140a2d210b3099e24cedc935f3712f4161cca7f1))

### Bug Fixes

* : oauth2 ([5ad8de2](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/5ad8de2bcda6960f8d5d6470da53c115b4056c56))
* **demo-app:** update request parameter name for adding text to postcards ([f9cd2c0](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/f9cd2c0ecd5dcadaf9ccaf43ac379dc5646e7150))
* **demo-app:** update storage disk for preview image uploads ([3b805ce](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/3b805ceed9af2e9d06564962a5407417c401c0a0))
* image upload ([21e5aac](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/21e5aacdad90684e75808c249dba82e78b346514))
* increase body preview length in error messages for SwissPostConnector ([8a630cb](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/8a630cb7cfd209f078fd6d561ca9b4f40b2b489b))
* remove testbench ([f130d5c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/f130d5c64f12b06271c47ab22fe5d690d56fdf15))
* **requests:** implement multipart body handling for branding image and stamp uploads ([51adc31](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/51adc31513d134e78b9153352927e85a1493517e))

### Miscellaneous Chores

* add release-please manifest file for versioning ([ab614b4](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/ab614b41c3c677bb2fcf0bb3cc43e1fd21ed358b))
* remove PHP 8.4 from test workflow matrix ([fe6165c](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/fe6165c9b1dadc76b909c5663491462153f88b31))
* simplify test workflow by removing Windows OS and adjusting stability settings ([979b79e](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/979b79e049b156b9793e3cc08726ddcaad1e83f9))
* update test workflow to use Laravel 12 only ([2169c52](https://github.com/gigerIT/laravel-swiss-post-postcard-api-client/commit/2169c52ed557e57bf88c694e2ebd98a3b3c360c9))

## Changelog

All notable changes to `laravel-swiss-post-postcard-api-client` will be documented in this file.
