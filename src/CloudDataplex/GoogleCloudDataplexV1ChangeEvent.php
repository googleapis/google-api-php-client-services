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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ChangeEvent extends \Google\Collection
{
  /**
   * Action type is unspecified.
   */
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  /**
   * The resource was created.
   */
  public const ACTION_TYPE_CREATE = 'CREATE';
  /**
   * The resource was updated.
   */
  public const ACTION_TYPE_UPDATE = 'UPDATE';
  /**
   * The resource was deleted.
   */
  public const ACTION_TYPE_DELETE = 'DELETE';
  /**
   * Resource type is unspecified.
   */
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  /**
   * The resource is an EntryGroup.
   */
  public const RESOURCE_TYPE_ENTRY_GROUP = 'ENTRY_GROUP';
  /**
   * The resource is an Entry.
   */
  public const RESOURCE_TYPE_ENTRY = 'ENTRY';
  /**
   * The resource is an EntryLink.
   */
  public const RESOURCE_TYPE_ENTRY_LINK = 'ENTRY_LINK';
  protected $collection_key = 'aspectKeys';
  /**
   * Output only. The type of action that triggered this change event.
   *
   * @var string
   */
  public $actionType;
  /**
   * Output only. The keys of the Aspects that were modified in this change.
   * Only populated if the changed resource is an Entry or EntryLink. Uses the
   * same key format as Entry.aspects and EntryLink.aspects:
   * {project_number}.{location_id}.{aspect_type_id} for top-level aspects, or
   * {project_number}.{location_id}.{aspect_type_id}@{path} for path-level Entry
   * aspects.
   *
   * @var string[]
   */
  public $aspectKeys;
  /**
   * Output only. The email address of the user or service account that
   * initiated the change.
   *
   * @var string
   */
  public $author;
  /**
   * Output only. The field mask containing the paths of the fields modified in
   * this change. For CREATE and DELETE actions, this mask contains a single
   * path '*' representing a full change of all fields in the resource.
   *
   * @var string
   */
  public $changeMask;
  /**
   * Output only. The time when the change was applied to the catalog.
   *
   * @var string
   */
  public $eventTime;
  /**
   * Output only. Identifier. The relative resource name of the change event, in
   * the format: projects/{project_id_or_number}/locations/{location_id}/entryGr
   * oups/{entry_group_id}/changeEvents/{change_event_id}.
   *
   * @var string
   */
  public $name;
  protected $newStateType = GoogleCloudDataplexV1ResourceState::class;
  protected $newStateDataType = '';
  protected $oldStateType = GoogleCloudDataplexV1ResourceState::class;
  protected $oldStateDataType = '';
  /**
   * Output only. The relative resource name of the resource that was changed,
   * e.g.: projects/{project_id}/locations/{location_id}/entryGroups/{entry_grou
   * p_id}/entries/{entry_id}.
   *
   * @var string
   */
  public $resource;
  /**
   * Output only. The type of resource that was changed.
   *
   * @var string
   */
  public $resourceType;

  /**
   * Output only. The type of action that triggered this change event.
   *
   * Accepted values: ACTION_TYPE_UNSPECIFIED, CREATE, UPDATE, DELETE
   *
   * @param self::ACTION_TYPE_* $actionType
   */
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  /**
   * @return self::ACTION_TYPE_*
   */
  public function getActionType()
  {
    return $this->actionType;
  }
  /**
   * Output only. The keys of the Aspects that were modified in this change.
   * Only populated if the changed resource is an Entry or EntryLink. Uses the
   * same key format as Entry.aspects and EntryLink.aspects:
   * {project_number}.{location_id}.{aspect_type_id} for top-level aspects, or
   * {project_number}.{location_id}.{aspect_type_id}@{path} for path-level Entry
   * aspects.
   *
   * @param string[] $aspectKeys
   */
  public function setAspectKeys($aspectKeys)
  {
    $this->aspectKeys = $aspectKeys;
  }
  /**
   * @return string[]
   */
  public function getAspectKeys()
  {
    return $this->aspectKeys;
  }
  /**
   * Output only. The email address of the user or service account that
   * initiated the change.
   *
   * @param string $author
   */
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  /**
   * @return string
   */
  public function getAuthor()
  {
    return $this->author;
  }
  /**
   * Output only. The field mask containing the paths of the fields modified in
   * this change. For CREATE and DELETE actions, this mask contains a single
   * path '*' representing a full change of all fields in the resource.
   *
   * @param string $changeMask
   */
  public function setChangeMask($changeMask)
  {
    $this->changeMask = $changeMask;
  }
  /**
   * @return string
   */
  public function getChangeMask()
  {
    return $this->changeMask;
  }
  /**
   * Output only. The time when the change was applied to the catalog.
   *
   * @param string $eventTime
   */
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  /**
   * @return string
   */
  public function getEventTime()
  {
    return $this->eventTime;
  }
  /**
   * Output only. Identifier. The relative resource name of the change event, in
   * the format: projects/{project_id_or_number}/locations/{location_id}/entryGr
   * oups/{entry_group_id}/changeEvents/{change_event_id}.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. The state of the resource after this change was applied. In
   * case of DELETE, this field is not set. This sub-message is populated ONLY
   * with the fields specified in the change_mask and ONLY with the aspects
   * specified in aspect_keys. This field is omitted in ListChangeEvents and
   * only returned in GetChangeEvent.
   *
   * @param GoogleCloudDataplexV1ResourceState $newState
   */
  public function setNewState(GoogleCloudDataplexV1ResourceState $newState)
  {
    $this->newState = $newState;
  }
  /**
   * @return GoogleCloudDataplexV1ResourceState
   */
  public function getNewState()
  {
    return $this->newState;
  }
  /**
   * Output only. The state of the resource before this change was applied. In
   * case of CREATE, this field is not set. This sub-message is populated ONLY
   * with the fields specified in the change_mask and ONLY with the aspects
   * specified in aspect_keys. This field is omitted in ListChangeEvents and
   * only returned in GetChangeEvent.
   *
   * @param GoogleCloudDataplexV1ResourceState $oldState
   */
  public function setOldState(GoogleCloudDataplexV1ResourceState $oldState)
  {
    $this->oldState = $oldState;
  }
  /**
   * @return GoogleCloudDataplexV1ResourceState
   */
  public function getOldState()
  {
    return $this->oldState;
  }
  /**
   * Output only. The relative resource name of the resource that was changed,
   * e.g.: projects/{project_id}/locations/{location_id}/entryGroups/{entry_grou
   * p_id}/entries/{entry_id}.
   *
   * @param string $resource
   */
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  /**
   * @return string
   */
  public function getResource()
  {
    return $this->resource;
  }
  /**
   * Output only. The type of resource that was changed.
   *
   * Accepted values: RESOURCE_TYPE_UNSPECIFIED, ENTRY_GROUP, ENTRY, ENTRY_LINK
   *
   * @param self::RESOURCE_TYPE_* $resourceType
   */
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  /**
   * @return self::RESOURCE_TYPE_*
   */
  public function getResourceType()
  {
    return $this->resourceType;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1ChangeEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ChangeEvent');
