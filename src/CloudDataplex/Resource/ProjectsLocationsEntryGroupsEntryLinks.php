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

use Google\Service\CloudDataplex\GoogleCloudDataplexV1EntryLink;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListEntryLinksResponse;

/**
 * The "entryLinks" collection of methods.
 * Typical usage is:
 *  <code>
 *   $dataplexService = new Google\Service\CloudDataplex(...);
 *   $entryLinks = $dataplexService->projects_locations_entryGroups_entryLinks;
 *  </code>
 */
class ProjectsLocationsEntryGroupsEntryLinks extends \Google\Service\Resource
{
  /**
   * Creates an Entry Link. (entryLinks.create)
   *
   * @param string $parent Required. The resource name of the parent Entry Group:
   * projects/{project_id_or_number}/locations/{location_id}/entryGroups/{entry_gr
   * oup_id}.
   * @param GoogleCloudDataplexV1EntryLink $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string entryLinkId Required. Entry Link identifier * Must contain
   * only lowercase letters, numbers and hyphens. * Must start with a letter. *
   * Must be between 1-63 characters. * Must end with a number or a letter. * Must
   * be unique within the EntryGroup.
   * @return GoogleCloudDataplexV1EntryLink
   * @throws \Google\Service\Exception
   */
  public function create($parent, GoogleCloudDataplexV1EntryLink $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
  /**
   * Deletes an Entry Link. (entryLinks.delete)
   *
   * @param string $name Required. The resource name of the Entry Link: projects/{
   * project_id_or_number}/locations/{location_id}/entryGroups/{entry_group_id}/en
   * tryLinks/{entry_link_id}.
   * @param array $optParams Optional parameters.
   * @return GoogleCloudDataplexV1EntryLink
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
  /**
   * Gets an Entry Link. (entryLinks.get)
   *
   * @param string $name Required. The resource name of the Entry Link: projects/{
   * project_id_or_number}/locations/{location_id}/entryGroups/{entry_group_id}/en
   * tryLinks/{entry_link_id}.
   * @param array $optParams Optional parameters.
   * @return GoogleCloudDataplexV1EntryLink
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
  /**
   * Lists Entry Links within an Entry Group.
   * (entryLinks.listProjectsLocationsEntryGroupsEntryLinks)
   *
   * @param string $parent Required. The resource name of the EntryGroup, of the
   * form: projects/{project_number}/locations/{location_id}/entryGroups/{entry_gr
   * oup_id}.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter A filter on the entry links to return. Filters are
   * case-sensitive. You can filter the request by the following fields:
   * entry_link_type: Filters all the entry links of the specified entry link
   * type. entry_references.name: Filters all the entry links that have the
   * specified entry as a reference.Example filter expressions: entry_link_type="p
   * rojects/{project_number}/locations/{location_id}/entryLinkTypes/{entry_link_t
   * ype}" entry_references.name="projects/{project_number}/locations/{location_id
   * }/entryGroups/{entry_group_id}/entries/{entry_id}"Note that filter supports
   * only project number in the filter expression. Project ID is not supported.
   * @opt_param int pageSize Maximum number of EntryLinks to return. The service
   * may return fewer than this value. If unspecified, at most 10 EntryLinks will
   * be returned. The maximum value is 1000; values above 1000 will be coerced to
   * 1000.
   * @opt_param string pageToken Page token received from a previous
   * ListEntryLinks call. Provide this to retrieve the subsequent page.
   * @return GoogleCloudDataplexV1ListEntryLinksResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsEntryGroupsEntryLinks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListEntryLinksResponse::class);
  }
  /**
   * Updates an Entry Link. (entryLinks.patch)
   *
   * @param string $name Output only. Immutable. Identifier. The relative resource
   * name of the Entry Link, of the form: projects/{project_id_or_number}/location
   * s/{location_id}/entryGroups/{entry_group_id}/entryLinks/{entry_link_id}
   * @param GoogleCloudDataplexV1EntryLink $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param bool allowMissing Optional. If set to true and the entry link
   * doesn't exist, the service will create it.
   * @opt_param string aspectKeys Optional. The map keys of the Aspects which the
   * service should modify. It should be the aspect type reference in the format
   * {project_id_or_number}.{location_id}.{aspect_type_id}.If this field is left
   * empty, the service treats it as specifying exactly those Aspects present in
   * the request.
   * @return GoogleCloudDataplexV1EntryLink
   * @throws \Google\Service\Exception
   */
  public function patch($name, GoogleCloudDataplexV1EntryLink $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsEntryGroupsEntryLinks::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsEntryGroupsEntryLinks');
