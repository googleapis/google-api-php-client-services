<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\FirebaseCrashlytics\Resource;

use Google\Service\FirebaseCrashlytics\BatchGetEventsResponse;
use Google\Service\FirebaseCrashlytics\ListEventsResponse;

/**
 * The "events" collection of methods.
 * Typical usage is:
 *  <code>
 *   $firebasecrashlyticsService = new Google\Service\FirebaseCrashlytics(...);
 *   $events = $firebasecrashlyticsService->projects_apps_events;
 *  </code>
 */
class ProjectsAppsEvents extends \Google\Service\Resource
{
  /**
   * Fetch a batch of up to 100 events by name. Every entry in `names` must match
   * the `parent` app and project (`project` may be `-`), or the entire request
   * fails with `INVALID_ARGUMENT`. Requested event IDs that do not exist for the
   * `parent` app (including IDs belonging to another app) or lack retained
   * details (for example, not sampled for detailed storage on mobile, deleted via
   * `DeleteUserCrashReports`, or past the 90-day retention window) are omitted
   * from the response. (events.batchGet)
   *
   * @param string $parent Required. The firebase application. Format:
   * "projects/{project}/apps/{app_id}".
   * @param array $optParams Optional parameters.
   *
   * @opt_param string names Required. The resource names of the desired events. A
   * maximum of 100 events can be retrieved in a batch. Format:
   * "projects/{project}/apps/{app_id}/events/{event_id}". The app_id and event_id
   * are required, but project may be "-" to conserve space in long URIs.
   * @opt_param string readMask Optional. The list of Event fields to include in
   * the response. If omitted, the full event is returned.
   * @return BatchGetEventsResponse
   * @throws \Google\Service\Exception
   */
  public function batchGet($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetEventsResponse::class);
  }
  /**
   * List the events for an issue matching filter criteria, sorted in descending
   * order by timestamp. For mobile apps, this method mirrors the Firebase console
   * and returns only events for which full event details were retained within the
   * 90-day retention window. When an issue and app version generate high event
   * volume, Crashlytics retains full details for a representative sample of
   * events rather than every occurrence; events deleted via
   * `DeleteUserCrashReports` are also omitted. All processed events remain
   * counted in `GetReport` aggregate metrics and exported to BigQuery, so use the
   * [Crashlytics BigQuery
   * export](https://firebase.google.com/docs/crashlytics/bigquery-export) for
   * complete event-level exports or reconciliation. For web apps, this method
   * returns up to 10,000 matching events from Cloud Logging and is subject to any
   * configured web session sampling. (events.listProjectsAppsEvents)
   *
   * @param string $parent Required. The Firebase application. Format:
   * "projects/{project}/apps/{app_id}".
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter.browser.displayNames Optional. Only count events
   * from the given browser. This string matches Browser.display_name. Format:
   * "name (display_version)" e.g. "Chrome (123)", or just "name" for all possible
   * versions, e.g. simply "Chrome".
   * @opt_param string filter.device.displayNames Only counts events from the
   * given Device model. This string matches Device.display_name. Format:
   * "manufacturer (model)" e.g. "Google (Pixel 6)", or just "manufacturer" for
   * all possible models, e.g. simply "Google". Note that a device's
   * marketing_name field can not be used for filtering.
   * @opt_param string filter.device.formFactors Only counts events from devices
   * with the given form factor (e.g. phone or tablet).
   * @opt_param string filter.interval.endTime Optional. Exclusive end of the
   * interval. If specified, a Timestamp matching this interval will have to be
   * before the end.
   * @opt_param string filter.interval.startTime Optional. Inclusive start of the
   * interval. If specified, a Timestamp matching this interval will have to be
   * the same or after the start.
   * @opt_param string filter.issue.content Optional. Only available for
   * `topIssues` reports; ignored on other reports and `ListEvents`. For mobile
   * apps, matches substrings of the issue title and subtitle. For web apps, a
   * space-separated list of filter terms matched against the contents of the
   * issue (including the title and the stack trace): Matches must begin at
   * alphanumeric tokens, i.e., 'util.Sorted' matches 'java.util.SortedSet' but
   * not 'myutil.SortedArray'. The filter matches if all filter terms match. All
   * non-alphanumeric characters are ignored for matching. Filtering is assumed to
   * be prefix-search and order-independent unless phrases are surrounded by "".
   * Any terms contained in quotes are searched using exact-match (given filter
   * term "foo", we will not return "foobar"), and must appear in the order given
   * exactly. To get order-dependence but prefix-search, use a * within the quotes
   * ("abc foo*" will match "abc foobar", but not "foo abc" "abcd foobar", or "abc
   * xyz foobar").
   * @opt_param string filter.issue.errorTypes Optional. Only counts events of the
   * given error types. Mobile apps only; rejected with `INVALID_ARGUMENT` for web
   * apps. This field matches Issue.error_type.
   * @opt_param string filter.issue.id Optional. Only counts events in the given
   * issue ID. This field matches Issue.id.
   * @opt_param string filter.issue.signals Optional. Only returns issues
   * currently marked with the given signals. Mobile `topIssues` reports only;
   * ignored on other mobile reports and mobile `ListEvents`, and rejected with
   * `INVALID_ARGUMENT` for web apps. This field matches IssueSignals.signal.
   * @opt_param string filter.issue.state Optional. Deprecated: Prefer `states`
   * field. Only includes events for issues with the given issue state. Only
   * available for `topIssues` reports; ignored on other reports and `ListEvents`.
   * @opt_param string filter.issue.states Optional. Only includes events for
   * issues with the given issue states. Only available for `topIssues` reports;
   * ignored on other reports and `ListEvents`. If omitted on `topIssues`: mobile
   * apps default to `OPEN` issues only (specify `OPEN`, `CLOSED`, and `MUTED` to
   * include all states), while web apps include all issue states by default.
   * @opt_param string filter.issue.variantId Optional. Only counts events for the
   * given issue variant ID. Mobile apps only; rejected with `INVALID_ARGUMENT`
   * for web apps. This field matches IssueVariant.id.
   * @opt_param string filter.operatingSystem.displayNames Only counts events in
   * the given operating system and version. This string matches
   * OperatingSystem.display_name. Format: "osName (osVersion)" e.g. "Android
   * (11)". or just "osName" for all versions, e.g. simply "iPadOS".
   * @opt_param string filter.version.displayNames Only counts events in the given
   * app version. This string matches Version.display_name. Format:
   * "display_version (build_version)" e.g. "1.2.3 (456)".
   * @opt_param string filterExpression Optional. Filters events by
   * `crashlytics_session_id` and/or
   * [`custom_keys`](https://firebase.google.com/docs/crashlytics/customize-crash-
   * reports#add-keys). Supported fields and forms: * `crashlytics_session_id`
   * (mobile apps only; matches Event.crashlytics_session_id): * Equality:
   * `crashlytics_session_id = "abc"` * Has: `crashlytics_session_id:"abc"`
   * (matches the same events as equality) * OR across session IDs:
   * `crashlytics_session_id = "abc" OR crashlytics_session_id = "def"` *
   * `custom_keys.` (matches Event.custom_keys): * Equality: `custom_keys.level =
   * "vip"` * Has: `custom_keys.level:"vip"` (matches the same events as equality)
   * * Presence: `custom_keys.level:*` * OR across values of one key:
   * `custom_keys.level = "vip" OR custom_keys.level = "enterprise"` * AND across
   * different fields or custom keys: * `(crashlytics_session_id = "abc" OR
   * crashlytics_session_id = "def") AND custom_keys.level = "vip"` *
   * `custom_keys.level = "vip" AND custom_keys.region = "us"` Filtering by
   * `crashlytics_session_id` is supported only for mobile apps; requests for web
   * apps that specify `crashlytics_session_id` are rejected with
   * INVALID_ARGUMENT. Custom keys and values are case-sensitive. Keys and values
   * containing spaces must be double-quoted, for example `custom_keys."app state"
   * = "background"`. Empty `crashlytics_session_id` values, OR across different
   * fields or keys, repeating the same field or key within an AND, NOT, and
   * comparators other than `=` and `:` are rejected with INVALID_ARGUMENT.
   * Wildcards are not supported in values; for custom keys, use `custom_keys.:*`
   * to match events that set a key to any value. This filter expression applies
   * in addition to the `filter` field above. The syntax is a subset of
   * [AIP-160](https://google.aip.dev/160).
   * @opt_param int pageSize Optional. The maximum number of events per page. If
   * omitted, defaults to 25 for mobile apps and 10 for web apps.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * call. For mobile apps, this token is valid for 10 minutes after it is issued.
   * @opt_param string readMask Optional. The list of Event fields to include in
   * the response (mobile apps only; ignored for web apps). If omitted, the full
   * event is returned.
   * @return ListEventsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsAppsEvents($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEventsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsAppsEvents::class, 'Google_Service_FirebaseCrashlytics_Resource_ProjectsAppsEvents');
