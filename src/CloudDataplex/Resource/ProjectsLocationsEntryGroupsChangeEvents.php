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

namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1ChangeEvent;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListChangeEventsResponse;

/**
 * The "changeEvents" collection of methods.
 * Typical usage is:
 *  <code>
 *   $dataplexService = new Google\Service\CloudDataplex(...);
 *   $changeEvents = $dataplexService->projects_locations_entryGroups_changeEvents;
 *  </code>
 */
class ProjectsLocationsEntryGroupsChangeEvents extends \Google\Service\Resource
{
  /**
   * Gets details of a single ChangeEvent. (changeEvents.get)
   *
   * @param string $name Required. The resource name of the ChangeEvent, in the
   * format: projects/{project_id_or_number}/locations/{location_id}/entryGroups/{
   * entry_group_id}/changeEvents/{change_event_id}.
   * @param array $optParams Optional parameters.
   * @return GoogleCloudDataplexV1ChangeEvent
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1ChangeEvent::class);
  }
  /**
   * Lists ChangeEvents under an entry group, or across all entry groups in a
   * project and location (using wildcard -). Results are returned in reverse
   * chronological order (event_time descending). The new_state and old_state
   * fields in the returned ChangeEvent objects are omitted. Use GetChangeEvent to
   * retrieve them. (changeEvents.listProjectsLocationsEntryGroupsChangeEvents)
   *
   * @param string $parent Required. The parent entry group name, in the format: p
   * rojects/{project_id_or_number}/locations/{location_id}/entryGroups/{entry_gro
   * up_id}. Use - as the entry_group_id to list change events across all entry
   * groups.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter Optional. Filter expression to restrict the returned
   * change events. Supported filter fields and operators: - resource: Exact match
   * (=) or prefix match (:). - resource_type: Exact match (=). - action_type:
   * Exact match (=). - author: Exact match (=). - event_time: Relational
   * operators (>, >=, <, <=). - aspect_keys: Has element operator (:). Filters by
   * modified aspect keys.String equality (=) and aspect_keys (:) support *
   * wildcards. * cannot be escaped to match a literal asterisk in these operators
   * ( is still treated as a wildcard), whereas resource: performs a literal
   * prefix match.
   * @opt_param int pageSize Optional. Maximum number of ChangeEvents to return.
   * The service may return fewer than this value. If unspecified, at most 10
   * events will be returned. The maximum value is 100; values above 100 will be
   * coerced to 100.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * ListChangeEvents call. Provide this to retrieve the subsequent page.
   * @return GoogleCloudDataplexV1ListChangeEventsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsEntryGroupsChangeEvents($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListChangeEventsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsEntryGroupsChangeEvents::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsEntryGroupsChangeEvents');
