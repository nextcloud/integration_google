<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Google\AuditLog;

use OCP\Log\Audit\CriticalActionPerformedEvent;

/**
 * Operations of this app that are written to the admin audit log
 */
enum Operation: string {
	case AccountConnected = 'integration_google.account.connected';
	case AccountDisconnected = 'integration_google.account.disconnected';
	case AdminConfigUpdated = 'integration_google.admin_config.updated';
	case DriveImportStarted = 'integration_google.drive_import.started';
	case PhotosImportStarted = 'integration_google.photos_import.started';
	case CalendarImported = 'integration_google.calendar.imported';
	case ContactsImported = 'integration_google.contacts.imported';

	/**
	 * Builds the audit event; the operation is attached on servers whose event supports it (Nextcloud 36+).
	 * Null parameters are logged as empty strings, as admin_audit drops entries with null parameters.
	 *
	 * @param array<string, string|int|null> $parameters named scalar parameters
	 */
	public function event(string $message, array $parameters = []): CriticalActionPerformedEvent {
		$parameters = array_map(static fn (string|int|null $value): string|int => $value ?? '', $parameters);
		$arguments = [$message, $parameters, false];
		if (method_exists(CriticalActionPerformedEvent::class, 'getOperation')) {
			$arguments[] = $this->value;
		}
		return new CriticalActionPerformedEvent(...$arguments);
	}
}
