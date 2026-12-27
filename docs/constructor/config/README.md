[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / config

# config

Current configuration

```tl
config#cc1a241e flags:# default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true force_try_ipv6:flags.14?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int channels_read_media_period:int tmp_sessions:flags.0?int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int reactions_default:flags.15?Reaction autologin_token:flags.16?string = Config;
```

* ID : `#cc1a241e`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/config/](https://tl.liveproto.dev/constructor/config/)
* Telegram docs : [core.telegram.org/constructor/config](https://core.telegram.org/constructor/config)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `default_p2p_contacts` | `true` | Flag `flags.3` | Whether the client should use P2P by default for phone calls with contacts |
| `preload_featured_stickers` | `true` | Flag `flags.4` | Whether the client should preload featured stickers |
| `revoke_pm_inbox` | `true` | Flag `flags.6` | Whether incoming private messages can be deleted for both participants |
| `blocked_mode` | `true` | Flag `flags.8` | Indicates that telegram is probably censored by governments/ISPs in the current region |
| `force_try_ipv6` | `true` | Flag `flags.14` | Whether to forcefully connect using IPv6 dcOptions, even if the client knows that IPv4 is available |
| `date` | `int` | Required | Current date at the server |
| `expires` | `int` | Required | Expiration date of this config: when it expires it'll have to be refetched using [help.getConfig](../../method/help.getConfig/README.md) |
| `test_mode` | [`Bool`](../../type/Bool/README.md) | Required | Whether we're connected to the test DCs |
| `this_dc` | `int` | Required | ID of the DC that returned the reply |
| `dc_options` | `Vector<`[`DcOption`](../../type/DcOption/README.md)`>` | Required | DC IP list |
| `dc_txt_domain_name` | `string` | Required | Domain name for fetching encrypted DC list from DNS TXT record |
| `chat_size_max` | `int` | Required | Maximum member count for normal groups |
| `megagroup_size_max` | `int` | Required | Maximum member count for supergroups |
| `forwarded_count_max` | `int` | Required | Maximum number of messages that can be forwarded at once using [messages.forwardMessages](../../method/messages.forwardMessages/README.md) |
| `online_update_period_ms` | `int` | Required | The client should update its online status every N milliseconds |
| `offline_blur_timeout_ms` | `int` | Required | Delay before offline status needs to be sent to the server |
| `offline_idle_timeout_ms` | `int` | Required | Time without any user activity after which it should be treated offline |
| `online_cloud_timeout_ms` | `int` | Required | If we are offline, but were online from some other client in last online\_cloud\_timeout\_ms milliseconds after we had gone offline, then delay offline notification for notify\_cloud\_delay\_ms milliseconds |
| `notify_cloud_delay_ms` | `int` | Required | If we are offline, but online from some other client then delay sending the offline notification for notify\_cloud\_delay\_ms milliseconds |
| `notify_default_delay_ms` | `int` | Required | If some other client is online, then delay notification for notification\_default\_delay\_ms milliseconds |
| `push_chat_period_ms` | `int` | Required | Not for client use |
| `push_chat_limit` | `int` | Required | Not for client use |
| `edit_time_limit` | `int` | Required | Only messages with age (in seconds) smaller than the one specified in this field can be edited |
| `revoke_time_limit` | `int` | Required | Only channel/supergroup messages with age smaller than the specified can be deleted |
| `revoke_pm_time_limit` | `int` | Required | Only private messages with age smaller than the specified can be deleted |
| `rating_e_decay` | `int` | Required | Exponential decay rate for computing top peer rating |
| `stickers_recent_limit` | `int` | Required | Maximum number of recent stickers |
| `channels_read_media_period` | `int` | Required | Indicates that round videos (video notes) and voice messages sent in channels and older than the specified period must be marked as read |
| `tmp_sessions` | `int` | Optional `flags.0` | Number of parallel sessions the client may open to the main connection of its home DC to increase throughput; if absent or ≤ 1, a single main session must be used |
| `call_receive_timeout_ms` | `int` | Required | Maximum allowed outgoing ring time in VoIP calls: if the user we're calling doesn't reply within the specified time (in milliseconds), we should hang up the call |
| `call_ring_timeout_ms` | `int` | Required | Maximum allowed incoming ring time in VoIP calls: if the current user doesn't reply within the specified time (in milliseconds), the call will be automatically refused |
| `call_connect_timeout_ms` | `int` | Required | VoIP connection timeout: if the instance of libtgvoip on the other side of the call doesn't connect to our instance of libtgvoip within the specified time (in milliseconds), the call must be aborted |
| `call_packet_timeout_ms` | `int` | Required | If during a VoIP call a packet isn't received for the specified period of time, the call must be aborted |
| `me_url_prefix` | `string` | Required | The domain to use to parse deep links |
| `autoupdate_url_prefix` | `string` | Optional `flags.7` | URL to use to auto-update the current app |
| `gif_search_username` | `string` | Optional `flags.9` | Username of the bot to use to search for GIFs |
| `venue_search_username` | `string` | Optional `flags.10` | Username of the bot to use to search for venues |
| `img_search_username` | `string` | Optional `flags.11` | Username of the bot to use for image search |
| `static_maps_provider` | `string` | Optional `flags.12` | ID of the map provider to use for venues |
| `caption_length_max` | `int` | Required | Maximum length of caption (length in utf8 codepoints) |
| `message_length_max` | `int` | Required | Maximum length of messages (length in utf8 codepoints) |
| `webfile_dc_id` | `int` | Required | DC ID to use to download webfiles |
| `suggested_lang_code` | `string` | Optional `flags.2` | Suggested language code |
| `lang_pack_version` | `int` | Optional `flags.2` | Language pack version |
| `base_lang_pack_version` | `int` | Optional `flags.2` | Basic language pack version |
| `reactions_default` | [`Reaction`](../../type/Reaction/README.md) | Optional `flags.15` | Default message reaction |
| `autologin_token` | `string` | Optional `flags.16` | Autologin token, click here for more info on URL authorization |

## Type

[`Config`](../../type/Config/README.md)

## Related

[`cdnConfig`](../../constructor/cdnConfig/README.md) , [`updateConfig`](../../constructor/updateConfig/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 78](../../layer/78/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Changed
* [Layer 63](../../layer/63/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 60](../../layer/60/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 52](../../layer/52/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 28](../../layer/28/README.md) : Changed
* [Layer 26](../../layer/26/README.md) : Changed
* [Layer 24](../../layer/24/README.md) : Changed
* [Layer 23](../../layer/23/README.md) : Changed
* [Layer 12](../../layer/12/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
