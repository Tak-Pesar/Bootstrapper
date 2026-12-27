[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / statsGroupTopAdmin

# statsGroupTopAdmin

Information about an active admin in a supergroup

```tl
statsGroupTopAdmin#d7584c87 user_id:long deleted:int kicked:int banned:int = StatsGroupTopAdmin;
```

* ID : `#d7584c87`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/statsGroupTopAdmin/](https://tl.liveproto.dev/constructor/statsGroupTopAdmin/)
* Telegram docs : [core.telegram.org/constructor/statsGroupTopAdmin](https://core.telegram.org/constructor/statsGroupTopAdmin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User ID |
| `deleted` | `int` | Required | Number of deleted messages for statistics period in consideration |
| `kicked` | `int` | Required | Number of kicked users for statistics period in consideration |
| `banned` | `int` | Required | Number of banned users for statistics period in consideration |

## Type

[`StatsGroupTopAdmin`](../../type/StatsGroupTopAdmin/README.md)

## Related

[`statsGroupTopInviter`](../../constructor/statsGroupTopInviter/README.md) , [`statsGroupTopPoster`](../../constructor/statsGroupTopPoster/README.md) , [`topPeerCategoryGroups`](../../constructor/topPeerCategoryGroups/README.md) , [`channelAdminLogEventActionDiscardGroupCall`](../../constructor/channelAdminLogEventActionDiscardGroupCall/README.md) , [`channelAdminLogEventActionStartGroupCall`](../../constructor/channelAdminLogEventActionStartGroupCall/README.md) , [`channelAdminLogEventActionToggleGroupCallSetting`](../../constructor/channelAdminLogEventActionToggleGroupCallSetting/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`groupCall`](../../constructor/groupCall/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Added
