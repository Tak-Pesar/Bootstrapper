[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / setDiscussionGroup

# channels.setDiscussionGroup

Associate a group to a channel as discussion group for that channel

```tl
channels.setDiscussionGroup#40582bb2 broadcast:InputChannel group:InputChannel = Bool;
```

* ID : `#40582bb2`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.setDiscussionGroup/](https://tl.liveproto.dev/method/channels.setDiscussionGroup/)
* Telegram docs : [core.telegram.org/method/channels.setDiscussionGroup](https://core.telegram.org/method/channels.setDiscussionGroup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `broadcast` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |
| `group` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Discussion group to associate to the channel |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BROADCAST_ID_INVALID` | Broadcast ID invalid |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `LINK_NOT_MODIFIED` | Discussion link not modified |
| 400 | `MEGAGROUP_ID_INVALID` | Invalid supergroup ID |
| 400 | `MEGAGROUP_PREHISTORY_HIDDEN` | Group with hidden history for new members can't be set as discussion groups |

## Related

[`channels.getGroupsForDiscussion`](../../method/channels.getGroupsForDiscussion/README.md)

## Layer history

* [Layer 100](../../layer/100/README.md) : Added
