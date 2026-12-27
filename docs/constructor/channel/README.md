[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channel

# channel

Channel/supergroup info

```tl
channel#7ad15240 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true call_not_empty:flags.24?true fake:flags.25?true gigagroup:flags.26?true noforwards:flags.27?true join_to_send:flags.28?true join_request:flags.29?true forum:flags.30?true flags2:# stories_hidden:flags2.1?true stories_hidden_min:flags2.2?true stories_unavailable:flags2.3?true signature_profiles:flags2.12?true autotranslation:flags2.15?true broadcast_messages_allowed:flags2.16?true monoforum:flags2.17?true forum_tabs:flags2.19?true in_news:flags2.21?true forum_sidebar:flags2.23?true id:long access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int usernames:flags2.0?Vector<Username> stories_max_id:flags2.4?RecentStory color:flags2.7?PeerColor profile_color:flags2.8?PeerColor emoji_status:flags2.9?EmojiStatus level:flags2.10?int subscription_until_date:flags2.11?int bot_verification_icon:flags2.13?long send_paid_messages_stars:flags2.14?long linked_monoforum_id:flags2.18?long linked_community_id:flags2.20?long pinned_msg_id:flags2.22?int = Chat;
```

* ID : `#7ad15240`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channel/](https://tl.liveproto.dev/constructor/channel/)
* Telegram docs : [core.telegram.org/constructor/channel](https://core.telegram.org/constructor/channel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether the current user is the creator of this channel |
| `left` | `true` | Flag `flags.2` | Whether the current user has left or is not a member of this channel |
| `broadcast` | `true` | Flag `flags.5` | Is this a channel? |
| `verified` | `true` | Flag `flags.7` | Is this channel verified by telegram? |
| `megagroup` | `true` | Flag `flags.8` | Is this a supergroup? Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `restricted` | `true` | Flag `flags.9` | Whether viewing/writing in this channel for a reason (see restriction\_reason) |
| `signatures` | `true` | Flag `flags.11` | Whether signatures are enabled (channels) |
| `min` | `true` | Flag `flags.12` | See min |
| `scam` | `true` | Flag `flags.19` | This channel/supergroup is probably a scam Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `has_link` | `true` | Flag `flags.20` | Whether this channel has a linked discussion group (or this supergroup is a channel's discussion group). The actual ID of the linked channel/supergroup is contained in [channelFull](../../constructor/channelFull/README.md).linked\_chat\_id. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `has_geo` | `true` | Flag `flags.21` | Whether this chanel has a geoposition |
| `slowmode_enabled` | `true` | Flag `flags.22` | Whether slow mode is enabled for groups to prevent flood in chat. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `call_active` | `true` | Flag `flags.23` | Whether a group call or livestream is currently active |
| `call_not_empty` | `true` | Flag `flags.24` | Whether there's anyone in the group call or livestream |
| `fake` | `true` | Flag `flags.25` | If set, this supergroup/channel was reported by many users as a fake or scam: be careful when interacting with it. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `gigagroup` | `true` | Flag `flags.26` | Whether this supergroup is a gigagroupChanges to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `noforwards` | `true` | Flag `flags.27` | Whether this channel or group is protected, thus does not allow forwarding messages from it |
| `join_to_send` | `true` | Flag `flags.28` | Whether a user needs to join the supergroup before they can send messages: can be false only for discussion groups , toggle using channels.toggleJoinToSendChanges to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `join_request` | `true` | Flag `flags.29` | Whether a user's join request will have to be approved by administrators, toggle using channels.toggleJoinToSendChanges to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `forum` | `true` | Flag `flags.30` | Whether this supergroup is a forum. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `flags2` | `#` | Bit field | Flags, see TL conditional fields |
| `stories_hidden` | `true` | Flag `flags2.1` | Whether we have hidden all stories posted by this channel |
| `stories_hidden_min` | `true` | Flag `flags2.2` | If set, indicates that the stories\_hidden flag was not populated, and its value must cannot be relied on; use the previously cached value, or re-fetch the constructor using [channels.getChannels](../../method/channels.getChannels/README.md) to obtain the latest value of the stories\_hidden flag |
| `stories_unavailable` | `true` | Flag `flags2.3` | No stories from the channel are visible |
| `signature_profiles` | `true` | Flag `flags2.12` | If set, messages sent by admins to this channel will link to the admin's profile (just like with groups) |
| `autotranslation` | `true` | Flag `flags2.15` | If set, autotranslation was enabled for all users by the admin of the channel, as specified here |
| `broadcast_messages_allowed` | `true` | Flag `flags2.16` | If set, this channel has an associated monoforum , and its ID is specified in the linked\_monoforum\_id flag |
| `monoforum` | `true` | Flag `flags2.17` | If set, this is a monoforum , and the ID of the associated channel is specified in the linked\_monoforum\_id |
| `forum_tabs` | `true` | Flag `flags2.19` | If set, enables the tabbed forum UI |
| `in_news` | `true` | Flag `flags2.21` |  |
| `forum_sidebar` | `true` | Flag `flags2.23` |  |
| `id` | `long` | Required | ID of the channel, see here for more info and the available ID range |
| `access_hash` | `long` | Optional `flags.13` | Access hash, see here for more info |
| `title` | `string` | Required | Title |
| `username` | `string` | Optional `flags.6` | Main active username |
| `photo` | [`ChatPhoto`](../../type/ChatPhoto/README.md) | Required | Profile photo |
| `date` | `int` | Required | Date when the user joined the supergroup/channel, or if the user isn't a member, its creation date |
| `restriction_reason` | `Vector<`[`RestrictionReason`](../../type/RestrictionReason/README.md)`>` | Optional `flags.9` | Contains the reason why access to this channel must be restricted. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.14` | Admin rights of the user in this channel (see rights) |
| `banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Optional `flags.15` | Banned rights of the user in this channel (see rights) |
| `default_banned_rights` | [`ChatBannedRights`](../../type/ChatBannedRights/README.md) | Optional `flags.18` | Default chat rights (see rights) |
| `participants_count` | `int` | Optional `flags.17` | Participant count |
| `usernames` | `Vector<`[`Username`](../../type/Username/README.md)`>` | Optional `flags2.0` | Additional usernames |
| `stories_max_id` | [`RecentStory`](../../type/RecentStory/README.md) | Optional `flags2.4` | Summary of the channel or supergroup's active stories |
| `color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags2.7` | The channel's accent color |
| `profile_color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags2.8` | The channel's profile color |
| `emoji_status` | [`EmojiStatus`](../../type/EmojiStatus/README.md) | Optional `flags2.9` | Emoji status |
| `level` | `int` | Optional `flags2.10` | Boost level. Changes to this flag should invalidate the local [channelFull](../../constructor/channelFull/README.md) cache for this channel/supergroup ID, see here for more info |
| `subscription_until_date` | `int` | Optional `flags2.11` | Expiration date of the Telegram Star subscription the current user has bought to gain access to this channel |
| `bot_verification_icon` | `long` | Optional `flags2.13` | Describes a bot verification icon |
| `send_paid_messages_stars` | `long` | Optional `flags2.14` | If set, this supergroup or monoforum has enabled paid messages , we might need to pay the specified amount of Stars to send messages to it, depending on the configured exceptions: check [channelFull](../../constructor/channelFull/README.md).send\_paid\_messages\_stars to see if the currently logged in user actually has to pay or not, see here for the full flow (only set for the monoforum, not the associated channel) |
| `linked_monoforum_id` | `long` | Optional `flags2.18` | For channels with associated monoforums, the monoforum ID. For Monoforums, the ID of the associated channel |
| `linked_community_id` | `long` | Optional `flags2.20` |  |
| `pinned_msg_id` | `int` | Optional `flags2.22` |  |

## Type

[`Chat`](../../type/Chat/README.md)

Other constructors of this type : [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`communityForbidden`](../../constructor/communityForbidden/README.md) , [`community`](../../constructor/community/README.md)

## Related

[`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`updateChannel`](../../constructor/updateChannel/README.md) , [`channelLocationEmpty`](../../constructor/channelLocationEmpty/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Changed
* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 121](../../layer/121/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 103](../../layer/103/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 93](../../layer/93/README.md) : Changed
* [Layer 78](../../layer/78/README.md) : Changed
* [Layer 77](../../layer/77/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 75](../../layer/75/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 46](../../layer/46/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
