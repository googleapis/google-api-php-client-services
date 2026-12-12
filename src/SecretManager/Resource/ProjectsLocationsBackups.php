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

namespace Google\Service\SecretManager\Resource;

use Google\Service\SecretManager\Backup;
use Google\Service\SecretManager\ListBackupsResponse;
use Google\Service\SecretManager\Operation;
use Google\Service\SecretManager\RestoreBackupRequest;

/**
 * The "backups" collection of methods.
 * Typical usage is:
 *  <code>
 *   $secretmanagerService = new Google\Service\SecretManager(...);
 *   $backups = $secretmanagerService->projects_locations_backups;
 *  </code>
 */
class ProjectsLocationsBackups extends \Google\Service\Resource
{
  /**
   * Creates a new Backup in a given project and location. (backups.create)
   *
   * @param string $parent Required. The resource name of the location where the
   * Backup will be created, in the format
   * `projects/{project}/locations/{location}`.
   * @param Backup $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string backupId Required. The ID to use for the backup, which will
   * become the final component of the backup's resource name.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function create($parent, Backup $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  /**
   * Deletes a single Backup. (backups.delete)
   *
   * @param string $name Required. The resource name of the Backup to delete, in
   * the format `projects/{project}/locations/{location}/backups/{backup}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string etag Optional. If set, the request will only succeed if it
   * matches the etag of the currently stored Backup.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  /**
   * Gets details of a single Backup. (backups.get)
   *
   * @param string $name Required. The resource name of the Backup, in the format
   * `projects/{project}/locations/{location}/backups/{backup}`.
   * @param array $optParams Optional parameters.
   * @return Backup
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Backup::class);
  }
  /**
   * Lists Backups in a given project and location.
   * (backups.listProjectsLocationsBackups)
   *
   * @param string $parent Required. The resource name of the location associated
   * with the Backups, in the format `projects/{project}/locations/{location}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter Optional. Filter expression to restrict the returned
   * Backups.
   * @opt_param string orderBy Optional. Field specification for sorting the
   * results in the response.
   * @opt_param int pageSize Optional. Maximum number of backups to return. The
   * service may return fewer than this value. If unspecified, at most 50 backups
   * will be returned. The maximum value is 1000; values above 1000 will be
   * coerced to 1000.
   * @opt_param string pageToken Optional. A token identifying a page of results
   * the server should return.
   * @return ListBackupsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsBackups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBackupsResponse::class);
  }
  /**
   * Updates the parameters of a single Backup. (backups.patch)
   *
   * @param string $name Identifier. Resource name of the backup. Format:
   * `projects/{project}/locations/{location}/backups/{backup}`
   * @param Backup $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Optional. Field mask is used to specify the
   * fields to be overwritten in the Backup resource by the update. The fields
   * specified in the `update_mask` are relative to the resource, not the full
   * request. A field will be overwritten if it is in the mask. If the user does
   * not provide a mask then all fields present in the request will be
   * overwritten.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function patch($name, Backup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  /**
   * Restores a Secret from the given Backup. This creates a *new* Secret
   * resource. The LRO tracks the restoration process, and the result of the LRO
   * is the newly created Secret. (backups.restore)
   *
   * @param string $name Required. The resource name of the Backup to restore
   * from. Format: `projects/{project}/locations/{location}/backups/{backup}`
   * @param RestoreBackupRequest $postBody
   * @param array $optParams Optional parameters.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function restore($name, RestoreBackupRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], Operation::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsBackups::class, 'Google_Service_SecretManager_Resource_ProjectsLocationsBackups');
