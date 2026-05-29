"use client"
// MUI Imports
import Typography from '@mui/material/Typography'
import Button from '@mui/material/Button'

// Third-party Imports
import classnames from 'classnames'
import Grid from '@mui/material/Grid2'
// Styles Imports
import frontCommonStyles from '@views/front-pages/styles.module.css'
import KnowledgeBase from '@/views/front-pages/help-center/KnowledgeBase'
import { Card, CardActions, CardContent, CardHeader, Collapse, Divider, Grid2, IconButton } from '@mui/material'
import CardNaskah from './CardNaskah'
import kategories from "./kategories.json"
import { useState } from 'react'

const KategoriComponent = function ({ kategori }) {
    const [expanded, setExpanded] = useState(false)
    return <Card>
        <CardContent>
            <Typography variant='h5' className='mbe-3'>
                {kategori?.name}
            </Typography>
        </CardContent>
        <CardActions className='justify-between card-actions-dense'>
            <Button onClick={() => setExpanded(!expanded)}>Details</Button>
            <IconButton onClick={() => setExpanded(!expanded)}>
                <i className={expanded ? 'tabler-chevron-up' : 'tabler-chevron-down'} />
            </IconButton>
        </CardActions>
        <Collapse in={expanded} timeout={300}>
            <Divider />
            <CardContent>
                <Typography color='text.secondary'>
                    I&#39;m a thing. But, like most politicians, he promised more than he could deliver. You won&#39;t have time
                    for sleeping, soldier, not with all the bed making you&#39;ll be doing. Then we&#39;ll go with that data
                    file! Hey, you add a one and two zeros to that or we walk! You&#39;re going to do his laundry? I&#39;ve got
                    to find a way to escape.
                </Typography>
            </CardContent>
        </Collapse>
    </Card>
}
const SearchPanel = function () {
    return <Card>
        <CardHeader title="Pencarian"></CardHeader>
        <CardContent>
            {kategories.map(function (kategori,index) {
                return <KategoriComponent key={index} kategori={kategori}></KategoriComponent>
            })}
        </CardContent>
    </Card>
}

export default SearchPanel