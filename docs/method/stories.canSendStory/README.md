[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / canSendStory

# stories.canSendStory

Check whether we can post stories as the specified peer

```tl
stories.canSendStory#30eb63f0 peer:InputPeer = stories.CanSendStoryCount;
```

* ID : `#30eb63f0`
* Schema : API , Layer 233
* Added : [Layer 162](../../layer/162/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.canSendStory/](https://tl.liveproto.dev/method/stories.canSendStory/)
* Telegram docs : [core.telegram.org/method/stories.canSendStory](https://core.telegram.org/method/stories.canSendStory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer from which we wish to post stories |

## Result

[`stories.CanSendStoryCount`](../../type/stories.CanSendStoryCount/README.md)

Constructors that can be returned : [`stories.canSendStoryCount`](../../constructor/stories.canSendStoryCount/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOOSTS_REQUIRED` | The specified channel must first be boosted by its users in order to perform this action |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `STORIES_TOO_MUCH` | You have hit the maximum active stories limit as specified by the story\_expiring\_limit\_\* client configuration parameters: you should buy a Premium subscription, delete an active story, or wait for the oldest story to expire |
| 400 | `STORY_SEND_FLOOD_MONTHLY_%d` | You've hit the monthly story limit as specified by the stories\_sent\_monthly\_limit\_\* client configuration parameters: wait %d seconds before posting a new story |
| 400 | `STORY_SEND_FLOOD_WEEKLY_%d` | You've hit the weekly story limit as specified by the stories\_sent\_weekly\_limit\_\* client configuration parameters: wait for %d seconds before posting a new story |

## Related

[`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.exportStoryLink`](../../method/stories.exportStoryLink/README.md) , [`stories.incrementStoryViews`](../../method/stories.incrementStoryViews/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.getStoryViewsList`](../../method/stories.getStoryViewsList/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 162](../../layer/162/README.md) : Added
