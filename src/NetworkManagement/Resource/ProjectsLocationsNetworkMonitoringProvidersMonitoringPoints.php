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

namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\HttpBody;
use Google\Service\NetworkManagement\ListMonitoringPointsResponse;
use Google\Service\NetworkManagement\MonitoringPoint;

/**
 * The "monitoringPoints" collection of methods.
 * Typical usage is:
 *  <code>
 *   $networkmanagementService = new Google\Service\NetworkManagement(...);
 *   $monitoringPoints = $networkmanagementService->projects_locations_networkMonitoringProviders_monitoringPoints;
 *  </code>
 */
class ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints extends \Google\Service\Resource
{
  /**
   * Downloads an install script for MonitoringPoints for a given network
   * monitoring provider. (monitoringPoints.downloadInstallScript)
   *
   * @param string $parent Required. Parent value for
   * DownloadInstallScriptRequest. Format: projects/{project}/locations/{location}
   * /networkMonitoringProviders/{network_monitoring_provider}
   * @param array $optParams Optional parameters.
   *
   * @opt_param string _password Optional. Password for logging into the
   * MonitoringPoint.
   * @opt_param string cloudDeploymentType Optional. Specifies the deployment type
   * for Cloud Monitoring Points. Supported values: `TERRAFORM` for `GCE_VM`;
   * `BICEP` or `TERRAFORM` for `AZURE_VM`; and `CLOUD_FORMATION` or `TERRAFORM`
   * for `AWS_EC2`. If unspecified, defaults to `TERRAFORM`, `BICEP`, and
   * `CLOUD_FORMATION`, respectively. Leave it unspecified for other types.
   * @opt_param string hostname Required. The hostname of the MonitoringPoint, for
   * example `test-vm`. Must contain only ASCII letters, digits, and hyphens. When
   * `monitoring_point_type` is `GCE_VM`, it must also be 1-40 characters long,
   * start with a lowercase letter, end with a lowercase letter or digit, and
   * contain no uppercase letters.
   * @opt_param string monitoringPointType Required. The type of the monitoring
   * point.
   * @opt_param string ntpServerAddress Optional. Network Time Protocol a user can
   * configure. If the user omits the field, the default is either NTP servers
   * provided in the DHCP lease or a set of well-known NTP servers pre-configured
   * on the monitoring point. This field can be an IP address or FQDN.
   * @opt_param string ntpServerSecondaryAddress Optional. Second NTP server.
   * @opt_param bool privateConnectivityEnabled Optional. Whether the
   * MonitoringPoint connects to the provider through private connectivity, such
   * as Private Service Connect. If `true`, the package for a `GCE_VM`,
   * `AZURE_VM`, or `AWS_EC2` MonitoringPoint uses the private endpoints of the
   * provider; otherwise, it uses the public endpoints. Not used for other types.
   * @opt_param string staticIpAddress.dnsServerAddress Required. DNS server.
   * @opt_param string staticIpAddress.dnsServerSecondaryAddress Optional. Second
   * DNS server.
   * @opt_param string staticIpAddress.domain Optional. Domain name of the
   * MonitoringPoint.
   * @opt_param string staticIpAddress.gatewayAddress Required. Gateway IP
   * address. Example: "100.80.40.1".
   * @opt_param string staticIpAddress.ipAddress Required. IP address of the
   * MonitoringPoint.
   * @opt_param string staticIpAddress.netmask Optional. Networkmask and CIDR
   * range. Example: "255.255.255.0/24"
   * @opt_param string timeZone.id IANA Time Zone Database time zone. For example
   * "America/New_York".
   * @opt_param string timeZone.version Optional. IANA Time Zone Database version
   * number. For example "2019a".
   * @opt_param bool useDhcp Optional. Dynamic Host Configuration Protocol, is a
   * network management protocol that automatically assigns IP addresses and other
   * network configuration parameters to devices connecting to a network.
   * @return HttpBody
   * @throws \Google\Service\Exception
   */
  public function downloadInstallScript($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('downloadInstallScript', [$params], HttpBody::class);
  }
  /**
   * Downloads an install script for recreating a specific MonitoringPoint with
   * the same GUID. The returned file depends on how the MonitoringPoint is
   * deployed: * Docker or Podman container: a tar.gz file with Docker Compose
   * files. * Helm: a tar.gz file with Helm chart values files. * Compute Engine
   * VM: a zip file with a Terraform package. * Azure VM: a zip file with an Azure
   * Bicep package (default) or a Terraform package. * AWS EC2 instance: a zip
   * file with an AWS CloudFormation package (default) or a Terraform package. A
   * MonitoringPoint whose `deployment_type` is `DOCKER`, `PODMAN`, or `HELM` gets
   * a container or Helm package, even if it runs in a cloud. Otherwise,
   * `host.cloud_provider` (`GCP`, `Azure`, or `AWS`) determines whether it is a
   * Compute Engine VM, Azure VM, or AWS EC2 instance. Other MonitoringPoints
   * can't be recreated. Only MonitoringPoints whose `connection_status` isn't
   * `ONLINE` can be recreated; otherwise, the request fails with
   * `FAILED_PRECONDITION`. Before you deploy the recreated package, delete or
   * stop the original container or Helm release, or delete the original VM, so
   * that only one deployment connects with the GUID. The package of a Compute
   * Engine VM, Azure VM, or AWS EC2 instance names its cloud resources after the
   * hostname, which can't change.
   * (monitoringPoints.downloadRecreateInstallScript)
   *
   * @param string $name Required. Resource name of the MonitoringPoint. Format: p
   * rojects/{project}/locations/{location}/networkMonitoringProviders/{network_mo
   * nitoring_provider}/monitoringPoints/{monitoring_point}
   * @param array $optParams Optional parameters.
   *
   * @opt_param string cloudDeploymentType Optional. Specifies the deployment type
   * for recreating a Compute Engine VM, Azure VM, or AWS EC2 instance. Supported
   * values: `TERRAFORM` for Compute Engine VMs; `BICEP` or `TERRAFORM` for Azure
   * VMs; and `CLOUD_FORMATION` or `TERRAFORM` for AWS EC2 instances. If
   * unspecified, defaults to `TERRAFORM`, `BICEP`, and `CLOUD_FORMATION`,
   * respectively. Must be unspecified for container and Helm MonitoringPoints.
   * @opt_param string hostname Optional. The hostname for the recreated
   * MonitoringPoint, for example `test-vm`. * Container or Helm MonitoringPoint:
   * it keeps the existing hostname unless you set a new one. A new hostname must
   * contain only ASCII letters, digits, and hyphens, and start with a letter or
   * digit. It's required if the existing hostname can't be used in the package. *
   * Compute Engine VM, Azure VM, or AWS EC2 instance: it always keeps the
   * existing hostname, like its GUID. A different hostname fails with
   * `INVALID_ARGUMENT`.
   * @opt_param bool privateConnectivityEnabled Optional. Whether the
   * MonitoringPoint connects to the provider through private connectivity, such
   * as Private Service Connect. If `true`, the package for a Compute Engine VM,
   * Azure VM, or AWS EC2 instance uses the private endpoints of the provider;
   * otherwise, it uses the public endpoints. It isn't taken from the existing
   * MonitoringPoint, so set it again if that MonitoringPoint uses private
   * connectivity. Ignored for container and Helm MonitoringPoints, whose packages
   * have files for both the public and the private endpoints.
   * @return HttpBody
   * @throws \Google\Service\Exception
   */
  public function downloadRecreateInstallScript($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('downloadRecreateInstallScript', [$params], HttpBody::class);
  }
  /**
   * Downloads the server connect configuration for a given network monitoring
   * provider. (monitoringPoints.downloadServerConnectConfig)
   *
   * @param string $parent Required. Parent value for
   * DownloadServerConnectConfigRequest. Format: projects/{project}/locations/{loc
   * ation}/networkMonitoringProviders/{network_monitoring_provider}
   * @param array $optParams Optional parameters.
   * @return HttpBody
   * @throws \Google\Service\Exception
   */
  public function downloadServerConnectConfig($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('downloadServerConnectConfig', [$params], HttpBody::class);
  }
  /**
   * Gets the MonitoringPoint resource. (monitoringPoints.get)
   *
   * @param string $name Required. Name of the resource. Format: projects/{project
   * }/locations/{location}/networkMonitoringProviders/{network_monitoring_provide
   * r}/monitoringPoints/{monitoring_point}
   * @param array $optParams Optional parameters.
   * @return MonitoringPoint
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MonitoringPoint::class);
  }
  /**
   * Lists MonitoringPoints for a given network monitoring provider. (monitoringPo
   * ints.listProjectsLocationsNetworkMonitoringProvidersMonitoringPoints)
   *
   * @param string $parent Required. Parent value for ListMonitoringPointsRequest.
   * Format: projects/{project}/locations/{location}/networkMonitoringProviders/{n
   * etwork_monitoring_provider}
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. The maximum number of monitoring points to
   * return. The service may return fewer than this value. If unspecified, at most
   * 20 monitoring points will be returned. The maximum value is 1000; values
   * above 1000 will be coerced to 1000.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * `ListMonitoringPoints` call. Provide this to retrieve the subsequent page.
   * When paginating, all other parameters provided to `ListMonitoringPoints` must
   * match the call that provided the page token.
   * @return ListMonitoringPointsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsNetworkMonitoringProvidersMonitoringPoints($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMonitoringPointsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints');
