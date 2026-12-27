[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storyItem

# storyItem

Represents a story

```tl
storyItem#16a4b93c flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true out:flags.16?true id:int date:int from_id:flags.18?Peer fwd_from:flags.17?StoryFwdHeader expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction albums:flags.19?Vector<int> music:flags.20?Document = StoryItem;
```

* ID : `#16a4b93c`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storyItem/](https://tl.liveproto.dev/constructor/storyItem/)
* Telegram docs : [core.telegram.org/constructor/storyItem](https://core.telegram.org/constructor/storyItem)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.5` | Whether this story is pinned on the user's profile |
| `public` | `true` | Flag `flags.7` | Whether this story is public and can be viewed by everyone |
| `close_friends` | `true` | Flag `flags.8` | Whether this story can only be viewed by our close friends, see here for more info |
| `min` | `true` | Flag `flags.9` | Full information about this story was omitted for space and performance reasons; use [stories.getStoriesByID](../../method/stories.getStoriesByID/README.md) to fetch full info about this story when and if needed |
| `noforwards` | `true` | Flag `flags.10` | Whether this story is protected and thus cannot be forwarded; clients should also prevent users from saving attached media (i.e. videos should only be streamed, photos should be kept in RAM, et cetera) |
| `edited` | `true` | Flag `flags.11` | Indicates whether the story was edited |
| `contacts` | `true` | Flag `flags.12` | Whether this story can only be viewed by our contacts |
| `selected_contacts` | `true` | Flag `flags.13` | Whether this story can only be viewed by a select list of our contacts |
| `out` | `true` | Flag `flags.16` | indicates whether we sent this story |
| `id` | `int` | Required | ID of the story |
| `date` | `int` | Required | When was the story posted |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.18` | Sender of the story |
| `fwd_from` | [`StoryFwdHeader`](../../type/StoryFwdHeader/README.md) | Optional `flags.17` | For reposted stories , contains info about the original story |
| `expire_date` | `int` | Required | When does the story expire |
| `caption` | `string` | Optional `flags.0` | Story caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Required | Story media |
| `media_areas` | `Vector<`[`MediaArea`](../../type/MediaArea/README.md)`>` | Optional `flags.14` | List of media areas, see here for more info on media areas |
| `privacy` | `Vector<`[`PrivacyRule`](../../type/PrivacyRule/README.md)`>` | Optional `flags.2` | Privacy rules indicating who can and can't view this story |
| `views` | [`StoryViews`](../../type/StoryViews/README.md) | Optional `flags.3` | View date and reaction information |
| `sent_reaction` | [`Reaction`](../../type/Reaction/README.md) | Optional `flags.15` | The reaction we sent |
| `albums` | `Vector<int>` | Optional `flags.19` | Albums this story is part of |
| `music` | [`Document`](../../type/Document/README.md) | Optional `flags.20` | If set, the audio track played as background music for the story |

## Type

[`StoryItem`](../../type/StoryItem/README.md)

Other constructors of this type : [`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) , [`storyItemSkipped`](../../constructor/storyItemSkipped/README.md)

## Related

[`storyItemDeleted`](../../constructor/storyItemDeleted/README.md) , [`storyItemSkipped`](../../constructor/storyItemSkipped/README.md) , [`foundStory`](../../constructor/foundStory/README.md) , [`recentStory`](../../constructor/recentStory/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`storyViews`](../../constructor/storyViews/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 174](../../layer/174/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
