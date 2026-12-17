/* jshint esversion: 6 */

/**
 * Nextcloud - google
 *
 *
 * This file is licensed under the Affero General Public License version 3 or
 * later. See the COPYING file.
 *
 * @author Julien Veyssier <eneiluj@posteo.net>
 * @copyright Julien Veyssier 2020
 */

import { createApp } from 'vue'
import PersonalSettings from './components/PersonalSettings.vue'
import { translate as t, translatePlural as n } from '@nextcloud/l10n'

import '@nextcloud/dialogs/style.css'

// eslint-disable-next-line
'use strict'

const app = createApp(PersonalSettings)
app.mixin({ methods: { t, n } })
app.mount('#google_prefs')
