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

use Google\Service\CloudDataplex\GoogleCloudDataplexV1Entry;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1LookupContextRequest;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1LookupContextResponse;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1LookupEntryLinksResponse;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ModifyEntryRequest;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1SearchEntriesResponse;
use Google\Service\CloudDataplex\GoogleCloudLocationListLocationsResponse;
use Google\Service\CloudDataplex\GoogleCloudLocationLocation;

/**
 * The "locations" collection of methods.
 * Typical usage is:
 *  <code>
 *   $dataplexService = new Google\Service\CloudDataplex(...);
 *   $locations = $dataplexService->projects_locations;
 *  </code>
 */
class ProjectsLocations extends \Google\Service\Resource
{
  /**
   * Gets information about a location. (locations.get)
   *
   * @param string $name Resource name for the location.
   * @param array $optParams Optional parameters.
   * @return GoogleCloudLocationLocation
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudLocationLocation::class);
  }
  /**
   * Lists information about the supported locations for this service.This method
   * lists locations based on the resource scope provided in the
   * ListLocationsRequest.name field: Global locations: If name is empty, the
   * method lists the public locations available to all projects. Project-specific
   * locations: If name follows the format projects/{project}, the method lists
   * locations visible to that specific project. This includes public, private, or
   * other project-specific locations enabled for the project.For gRPC and client
   * library implementations, the resource name is passed as the name field. For
   * direct service calls, the resource name is incorporated into the request path
   * based on the specific service implementation and version.
   * (locations.listProjectsLocations)
   *
   * @param string $name The resource that owns the locations collection, if
   * applicable.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string extraLocationTypes Optional. Do not use this field unless
   * explicitly documented otherwise. This is primarily for internal usage.
   * @opt_param string filter A filter to narrow down results to a preferred
   * subset. The filtering language accepts strings like "displayName=tokyo", and
   * is documented in more detail in AIP-160 (https://google.aip.dev/160).
   * @opt_param int pageSize The maximum number of results to return. If not set,
   * the service selects a default.
   * @opt_param string pageToken A page token received from the next_page_token
   * field in the response. Send that page token to receive the subsequent page.
   * @return GoogleCloudLocationListLocationsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudLocationListLocationsResponse::class);
  }
  /**
   * Looks up LLM Context for the specified resources.Note: For each resource,
   * LookupContext retrieves up to 10 linked Business Glossary terms (definition
   * entry links) and includes up to 25 top-level schema fields by default (when
   * all_schema_fields is false, subject to context_budget). On wide tables with
   * many column-level glossary terms, some linked terms may not be returned.
   * (locations.lookupContext)
   *
   * @param string $name Required. The project to which the request should be
   * attributed in the following form: projects/{project}/locations/{location}.
   * @param GoogleCloudDataplexV1LookupContextRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GoogleCloudDataplexV1LookupContextResponse
   * @throws \Google\Service\Exception
   */
  public function lookupContext($name, GoogleCloudDataplexV1LookupContextRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookupContext', [$params], GoogleCloudDataplexV1LookupContextResponse::class);
  }
  /**
   * Looks up an entry by name using the permission on the source system.
   * (locations.lookupEntry)
   *
   * @param string $name Required. The project to which the request should be
   * attributed in the following form: projects/{project}/locations/{location}.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string aspectTypes Optional. Limits the aspects returned to the
   * provided aspect types. It only works for CUSTOM view.
   * @opt_param string entry Required. The resource name of the Entry: projects/{p
   * roject}/locations/{location}/entryGroups/{entry_group}/entries/{entry}.
   * @opt_param string paths Optional. Limits the aspects returned to those
   * associated with the provided paths within the Entry. It only works for CUSTOM
   * view.
   * @opt_param string view Optional. View to control which parts of an entry the
   * service should return. Please check the limitations on returned aspects in
   * the Entry view documentation. Amount of returned aspects depends on the
   * selected Entry View.
   * @return GoogleCloudDataplexV1Entry
   * @throws \Google\Service\Exception
   */
  public function lookupEntry($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('lookupEntry', [$params], GoogleCloudDataplexV1Entry::class);
  }
  /**
   * Looks up Entry Links referencing the specified Entry.
   * (locations.lookupEntryLinks)
   *
   * @param string $name Required. The project to which the request should be
   * attributed to Format:
   * projects/{project_id_or_number}/locations/{location_id}.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string entry Required. The resource name of the referred Entry.
   * Format: projects/{project_id_or_number}/locations/{location_id}/entryGroups/{
   * entry_group_id}/entries/{entry_id}. Entry Links which references this entry
   * will be returned in the response.
   * @opt_param string entryLinkTypes Entry link types to filter the response by.
   * If empty, all entry link types will be returned. At most 10 entry link types
   * can be specified.
   * @opt_param string entryMode Mode of entry reference.
   * @opt_param int pageSize Maximum number of EntryLinks to return. The service
   * may return fewer than this value. If unspecified, at most 10 EntryLinks will
   * be returned. The maximum value is 10; values above 10 will be coerced to 10.
   * @opt_param string pageToken Page token received from a previous
   * LookupEntryLinks call. Provide this to retrieve the subsequent page. When
   * paginating, all other parameters that are provided to the LookupEntryLinks
   * request must match the call that provided the page token.
   * @return GoogleCloudDataplexV1LookupEntryLinksResponse
   * @throws \Google\Service\Exception
   */
  public function lookupEntryLinks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('lookupEntryLinks', [$params], GoogleCloudDataplexV1LookupEntryLinksResponse::class);
  }
  /**
   * Modifies an entry using the permission on the source system.
   * (locations.modifyEntry)
   *
   * @param string $name Required. The project to which the request should be
   * attributed in the following form: projects/{project}/locations/{location}.
   * @param GoogleCloudDataplexV1ModifyEntryRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GoogleCloudDataplexV1Entry
   * @throws \Google\Service\Exception
   */
  public function modifyEntry($name, GoogleCloudDataplexV1ModifyEntryRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('modifyEntry', [$params], GoogleCloudDataplexV1Entry::class);
  }
  /**
   * Searches for Entries matching the given query and scope.
   * (locations.searchEntries)
   *
   * @param string $name Required. The project to which the request should be
   * attributed in the following form: projects/{project}/locations/global.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string contexts Optional. Specifies the scope of the context in
   * which the search will be performed. This scope will also be used to perform
   * IAM checks, which if passing, will return all resources in the scope.
   * @opt_param string orderBy Optional. Specifies the ordering of results.
   * Supported values are: relevance last_modified_timestamp
   * last_modified_timestamp asc
   * @opt_param int pageSize Optional. Number of results in the search page. If
   * <=0, then defaults to 10. Max limit for page_size is 1000. Throws an invalid
   * argument for page_size > 1000.
   * @opt_param string pageToken Optional. Page token received from a previous
   * SearchEntries call. Provide this to retrieve the subsequent page.
   * @opt_param string query Required. The query against which entries in scope
   * should be matched. The query syntax is defined in Search syntax for Dataplex
   * Universal Catalog (https://cloud.google.com/dataplex/docs/search-syntax).
   * @opt_param string scope Optional. The scope under which the search should be
   * operating. It must either be organizations/ or projects/. If it is
   * unspecified, it defaults to the organization where the project provided in
   * name is located.
   * @opt_param bool semanticSearch Optional. Specifies whether the search should
   * understand the meaning and intent behind the query, rather than just matching
   * keywords.
   * @return GoogleCloudDataplexV1SearchEntriesResponse
   * @throws \Google\Service\Exception
   */
  public function searchEntries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchEntries', [$params], GoogleCloudDataplexV1SearchEntriesResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocations::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocations');
