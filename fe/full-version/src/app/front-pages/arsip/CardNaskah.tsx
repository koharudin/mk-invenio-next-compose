'use client'

// MUI Imports
import Card from '@mui/material/Card'
import CardMedia from '@mui/material/CardMedia'
import CardContent from '@mui/material/CardContent'
import Typography from '@mui/material/Typography'
import CardActions from '@mui/material/CardActions'
import Button from '@mui/material/Button'
import IconButton from '@mui/material/IconButton'
import Collapse from '@mui/material/Collapse'
import Divider from '@mui/material/Divider'
import { useState } from 'react'
import Grid from '@mui/material/Grid2'



export default function ({ naskah }) {
    const [expanded, setExpanded] = useState(false)
    return <Grid size={{ xs: 12, sm: 6, md: 4 }}><Card>
        <CardMedia image='/images/cards/3.png' className='bs-[185px]' />
        <CardContent>
            <Typography variant='h5' className='mbe-3'>
                Popular Uses Of The Internet
            </Typography>
            <Typography color='text.secondary'>
                Although cards can support multiple actions, UI controls, and an overflow menu.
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
    </Card></Grid>
}